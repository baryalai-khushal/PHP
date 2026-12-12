```mermaid
classDiagram
Displayable <|.. Product
Product <|-- DigitalProduct
Product <|-- PhysicalProduct
class Displayable { +display() array }
class Product {
 -int id
 -string name
 -float price
 -int stock
 +updatePrice(float price) void
 +updateStock(int stock) void
 +display() array
 +delivery() string
}
```
Products exist in an array during the current request. A refresh starts a new request.
