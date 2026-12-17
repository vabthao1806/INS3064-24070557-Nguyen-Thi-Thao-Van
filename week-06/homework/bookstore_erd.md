# Online Bookstore — Entity-Relationship Diagram (ERD)

## 1. Visual ASCII ERD (Crow's Foot Notation)

```text
+--------------------+          +--------------------+          +--------------------+
|     PUBLISHERS     |          |       BOOKS        |          |     CATEGORIES     |
+--------------------+          +--------------------+          +--------------------+
| PK publisher_id    | 1      N | PK book_id         |          | PK category_id     |<--+
|    name (UNIQUE)   |---------<| FK publisher_id    |          | FK parent_id (NULL)|---+ (Self-Ref 1:N)
|    address         |          |    isbn (UNIQUE)   |          |    name (UNIQUE)   |
|    website         |          |    title           |          |    description     |
|    contact_email   |          |    price           |          +--------------------+
+--------------------+          |    stock_quantity  |                     | 1
                                |    publication_date|                     |
                                |    description     |                     | N
                                +--------------------+          +--------------------+
                                  | 1            | 1            |  BOOK_CATEGORIES   |
                                  |              |              +--------------------+
                                  |              +-------------<| PK,FK book_id      |
                                  |                             | PK,FK category_id  |
                                  |                             +--------------------+
                                  | N
+--------------------+          +--------------------+
|      AUTHORS       |          |    BOOK_AUTHORS    |
+--------------------+          +--------------------+
| PK author_id       | 1      N | PK,FK book_id      |
|    full_name       |---------<| PK,FK author_id    |
|    biography       |          |    author_role     |
|    nationality     |          +--------------------+
+--------------------+

+--------------------+          +--------------------+          +--------------------+
|     CUSTOMERS      |          |       ORDERS       |          |    ORDER_ITEMS     |
+--------------------+          +--------------------+          +--------------------+
| PK customer_id     | 1      N | PK order_id        | 1      N | PK order_item_id   |
|    full_name       |---------<| FK customer_id     |---------<| FK order_id        |
|    email (UNIQUE)  |          |    order_date      |          | FK book_id         |>--- (to BOOKS 1:N)
|    password_hash   |          |    status          |          |    quantity        |
|    phone           |          |    total_amount    |          |    unit_price      |
|    address         |          |    shipping_address|          |    subtotal        |
|    created_at      |          +--------------------+          +--------------------+
+--------------------+
          | 1
          |
          | N
+--------------------+
|      REVIEWS       |
+--------------------+
| PK review_id       |
| FK customer_id     |
| FK book_id         |>--- (to BOOKS 1:N)
|    rating (1-5)    |
|    comment         |
|    review_date     |
+--------------------+