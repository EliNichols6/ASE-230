#!/bin/bash

echo "GET /items"
curl -s http://localhost:80/items
echo -e "\n"

echo "GET /items/1"
curl -s http://localhost:80/items/1
echo -e "\n"

echo "POST /items"
curl -s -X POST http://localhost:80/items -H "Content-Type: application/json" -d '{"name": "Test Item"}'
echo -e "\n"

echo "PUT /items/1"
curl -s -X PUT http://localhost:80/items/1 -H "Content-Type: application/json" -d '{"name": "Updated Item"}'
echo -e "\n"

echo "DELETE /items/1 (with Bearer token)"
curl -s -X DELETE http://localhost:80/items/1 -H "Authorization: Bearer mysecrettoken123"
echo -e "\n"

echo "GET /lists"
curl -s http://localhost:80/lists
echo -e "\n"

echo "GET /lists/1"
curl -s http://localhost:80/lists/1
echo -e "\n"

echo "POST /lists"
curl -s -X POST http://localhost:80/lists -H "Content-Type: application/json" -d '{"name": "Test List"}'
echo -e "\n"

echo "PUT /lists/1"
curl -s -X PUT http://localhost:80/lists/1 -H "Content-Type: application/json" -d '{"name": "Updated List"}'
echo -e "\n"

echo "DELETE /lists/1 (with Bearer token)"
curl -s -X DELETE http://localhost:80/lists/1 -H "Authorization: Bearer mysecrettoken123"
echo -e "\n"
