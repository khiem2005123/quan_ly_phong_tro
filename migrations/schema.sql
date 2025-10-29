CREATE TABLE rooms (
  id SERIAL PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  price NUMERIC(12,2) NOT NULL,
  image_path VARCHAR(255),
  created_at TIMESTAMP DEFAULT now()
);
