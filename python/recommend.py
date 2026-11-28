import sys
import json
import pandas as pd
import mysql.connector
from sklearn.metrics.pairwise import cosine_similarity
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.neighbors import NearestNeighbors

user_id = int(sys.argv[1])

# Load MovieLens Data
ratings_df = pd.read_csv("movielens_ratings.csv")  # userId, movieId, rating
movies_df = pd.read_csv("movielens_movies.csv")    # movieId, title, genres

# Step 1: Collaborative Filtering (CF)
user_movie_matrix = ratings_df.pivot(index='userId', columns='movieId', values='rating').fillna(0)

recommendations_cf = []

if len(user_movie_matrix) > 0:
    # Connect to your DB
    db = mysql.connector.connect(
        host="localhost", user="root", password="", database="film-recommendation"
    )
    cursor = db.cursor(dictionary=True)

    # Fetch user's ratings
    cursor.execute("SELECT movie_id, rating FROM ratings WHERE user_id = %s", (user_id,))
    user_ratings = cursor.fetchall()

    if user_ratings:
        user_vector = pd.Series(0, index=user_movie_matrix.columns)
        for r in user_ratings:
            user_vector[r['movie_id']] = r['rating']

        user_movie_matrix.loc[9999] = user_vector

        knn = NearestNeighbors(metric='cosine', algorithm='brute')
        knn.fit(user_movie_matrix)

        distances, indices = knn.kneighbors([user_vector], n_neighbors=6)
        similar_users = user_movie_matrix.iloc[indices[0][1:]].index.tolist()

        neighbor_ratings = ratings_df[ratings_df['userId'].isin(similar_users)]
        rated_ids = [r['movie_id'] for r in user_ratings]
        unseen = neighbor_ratings[~neighbor_ratings['movieId'].isin(rated_ids)]

        top_recs = (
            unseen.groupby('movieId')['rating'].mean()
            .reset_index()
            .sort_values('rating', ascending=False)
            .head(5)
        )

        

        for _, row in top_recs.iterrows():
            movie_id = int(row['movieId'])
            match = movies_df[movies_df['movieId'] == movie_id]
            if not match.empty:
                m = match.iloc[0]
                recommendations_cf.append({
                    "title": m["title"],
                    "genre": m["genres"],
                    "description": "Collaborative filtering"
                })

# Step 2: Content-Based Filtering (CBF) - Genre match
recommendations_cb = []

cursor.execute("SELECT * FROM movies")
movies = cursor.fetchall()
movie_df = pd.DataFrame(movies)

cursor.execute("SELECT preferred_genres FROM users WHERE id = %s", (user_id,))
user = cursor.fetchone()
preferred_genres = user['preferred_genres'].split(",") if user and user['preferred_genres'] else []

if not movie_df.empty and preferred_genres:
    movie_df['genre'] = movie_df['genre'].fillna('')
    movie_df['score'] = movie_df['genre'].apply(
        lambda g: sum(p.lower().strip() in g.lower() for p in preferred_genres)
    )
    genre_matches = movie_df[movie_df['score'] > 0]
    recommendations_cb = genre_matches.sort_values(by='score', ascending=False).head(5).to_dict(orient='records')

# Step 3: Fallback if both are empty
fallback = []
if not recommendations_cf and not recommendations_cb:
    fallback = movie_df.sample(n=5).to_dict(orient='records')

# Step 4: Merge & Prepare Final Output
final_recs = []

# Prioritize CF
if recommendations_cf:
    final_recs = recommendations_cf
elif recommendations_cb:
    final_recs = [
        {
            "title": m["title"],
            "genre": m["genre"],
            "description": "Content-based filtering"
        } for m in recommendations_cb
    ]
else:
    final_recs = [
        {
            "title": m["title"],
            "genre": m["genre"],
            "description": "Popular/Fallback"
        } for m in fallback
    ]

print(json.dumps(final_recs))
