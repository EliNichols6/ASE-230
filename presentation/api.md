---
marp: true
size: 4:3
paginate: true
title: Project 1 – API Documentation
---

# Project 1 – API Documentation

Documenting 10 RESTful API endpoints  
built with PHP & MySQL.

---

# Database Tables

This API connects to two MySQL tables:

1. `items`
2. `lists`

---

# Table Schemas - items
1. `items`

CREATE TABLE items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  type VARCHAR(100),
  list_id INT, 
  FOREIGN KEY (list_id) REFERENCES lists(id)
);

---

# Table Schemas - lists
1.  `lists`

CREATE TABLE lists (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  type VARCHAR(100)
);

---
# 10 Total API Endpoints
---
# 8 Non-token Bearing API Endpoints:
1. `GET /items` – Get all items  
2. `GET /items/{id}` – Get item by ID  
3. `POST /items` – Create new item  
4. `PUT /items/{id}` – Update item  
5. `GET /lists` – Get all lists  
6. `GET /lists/{id}` – Get list by ID  
7. `POST /lists` – Create new list  
8. `PUT /lists/{id}` – Update list  

---
# 2 Token Bearing API Endpoints:
1. `DELETE /items/{id}` -> Delete item
2. `DELETE /lists/{id}` -> Delete list
---
# 1. GET /items

Returns all items.

**Method:** `GET`  
**URL:** `/items`  
**Response:** JSON array of items.

---

# 2. GET /items/{id}

Returns a single item by ID.

**Method:** `GET`  
**URL:** `/items/1`  
**Response:** Item object or error.

---

# 3. POST /items

Creates a new item.

**Method:** `POST`  
**URL:** `/items`  
**Body:** `{ "name": "Item Name" }`  
**Response:** New item ID.

---

# 4. PUT /items/{id}

Updates an existing item.

**Method:** `PUT`  
**URL:** `/items/1`  
**Body:** `{ "name": "New Name" }`  
**Response:** Update message.

---

# 5. GET /lists

Returns all lists.

**Method:** `GET`  
**URL:** `/lists`  
**Response:** JSON array of lists.

---

# 6. GET /lists/{id}

Returns a single list by ID.

**Method:** `GET`  
**URL:** `/lists/1`  
**Response:** List object or error.

---

# 7. POST /lists

Creates a new list.

**Method:** `POST`  
**URL:** `/lists`  
**Body:** `{ "name": "List Name" }`  
**Response:** New list ID.

---

# 8. PUT /lists/{id}

Updates an existing list.

**Method:** `PUT`  
**URL:** `/lists/1`  
**Body:** `{ "name": "Updated Name" }`  
**Response:** Update message.

---

# 9. DELETE /items/{id}

**Requires Bearer Token**

**Method:** `DELETE`  
**URL:** `/items/1`  
**Header:** `Authorization: Bearer mysecrettoken123`  
**Response:** Deletion message.

---

# 10. DELETE /lists/{id}

**Requires Bearer Token**

**Method:** `DELETE`  
**URL:** `/lists/1`  
**Header:** `Authorization: Bearer mysecrettoken123`  
**Response:** Deletion message.

---

# Accessing the API

There are two main ways to access and test the REST API:

1. **Web Frontend (GUI)**
2. **Shell Script with `curl` Commands**

---

# 1. Web Frontend

frontend.html

---

# 2. Shell Script (`curl`)

test_api.sh

---
# Thank You!

This concludes the API documentation  
---
