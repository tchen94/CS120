# CS 120 Web Programming - Assignment SQL: Deliverable

## Part 1 Queries (show query seperately plus a screen shot of the result):

### Display the company name, contact name, and city for all CUSTOMERS.

```sql
SELECT CustomerName, ContactName, City
FROM Customers;
```

![alt text](image.png)

### Display all information for all German SUPPLIERS

```sql
SELECT * FROM Suppliers
WHERE Country = 'Germany';
```

![alt text](image-1.png)

### Display name and price of all PRODUCTS whose price is between $10 and $20 (inclusive) sorted from lowest to highest price

```sql
SELECT ProductName, Price FROM Products
WHERE Price BETWEEN 10 AND 20
ORDER BY Price ASC;
```

![alt text](image-2.png)

### Display the PRODUCT name and price for suppliers 9-15 sorted by supplier number and then by product name. Do this twice: with and without the BETWEEN construct.

```sql
SELECT ProductName, Price FROM Products
WHERE SupplierID BETWEEN 9 AND 15
ORDER BY SupplierID, ProductName;
```

![alt text](image-3.png)

```sql
SELECT ProductName, Price FROM Products
WHERE SupplierID >= 9 AND SupplierID <= 15
ORDER BY SupplierID, ProductName;
```

![alt text](image-10.png)

## Part 2 - ERD Diagram

This was how I was taught to create an ERD diagram in my Database class - we used
Chen's notation.

![alt text](songs-erd.png)

## Screenshots of database tables created in phpMyAdmin

### Artist

![alt text](image-4.png)

### Genre

![alt text](image-5.png)

### Song

![alt text](image-6.png)

### SongGenre

![alt text](image-7.png)

## Part 2 - Queries (show query plus screenshot of the result)

### Show all song titles and the corresponding artist

```sql
SELECT Song.title AS song_title, Artist.name AS artist_name
FROM Song, Artist
WHERE Song.artist_id = Artist.artist_id;
```

![alt text](image-8.png)

### Show all titles and all genres that correspond to them

```sql
SELECT Song.title AS song_title, Genre.name AS genre_name
FROM Song, Genre, SongGenre
WHERE Song.song_id = SongGenre.song_id
AND Genre.genre_id = SongGenre.genre_id;
```

![alt text](image-9.png)
