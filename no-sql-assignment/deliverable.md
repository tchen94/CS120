# CS120 Web Programming: NoSQL Assignment 9

## Part 1

### Screenshot of your database collection in Atlas (paste below)

![alt text](image.png)

### Query to get all documents from one genre

- Genre is: "classic rock"
- Query is: `{ genres: "classic rock" }`
- Screenshot of the query running (paste below)

  ![alt text](image-1.png)

## Part 2: Copy/paste the query and results from the console

### 1. Select the database

- Query: `use song_library`
- Result:

  ![alt text](image-2.png)

### 2. Show collections in the database

- Query: `show collections`
- Result:

  ![alt text](image-3.png)

### 3. Show all data for all documents

- Query: `db.songs.find()`
- Result:

  ![alt text](image-4.png)

### 4. Show title, artist and genres that correspond to each song

- Query: `db.songs.find({}, { title: 1, artist: 1, genres: 1, _id: 0 })`
- Result:

  ![alt text](image-5.png)

### 5. Show titles for a particular genre

- Query: `db.songs.find({ genres: "classic rock" }, { title: 1, _id: 0 })`
- Result:

  ![alt text](image-6.png)

### 6. Show title and artist for songs that belong to 2 genres

- Query: `db.songs.find({ genres: { $size: 2 } }, { title: 1, artist: 1, _id: 0 })`
- Result:

![alt text](image-7.png)
