from pinecone import Pinecone

PINECONE_API_KEY = "pcsk_6PGZNZ_KcE8nhNcaJTQQM8sMCUnVNQy8yJbK81D2Nj1kLKqbNBqFxUV5TPP76GMQu4CUYB"
INDEX_NAME = "admission-chatbot"

pc = Pinecone(api_key=PINECONE_API_KEY)
try:
    index = pc.Index(INDEX_NAME)
    stats = index.describe_index_stats()
    print(f"Index Stats: {stats}")
except Exception as e:
    print(f"Error: {e}")
