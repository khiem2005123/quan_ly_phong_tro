CREATE TABLE rooms (
  id SERIAL PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  price NUMERIC(12,2) NOT NULL,
  image_path VARCHAR(255),
  created_at TIMESTAMP DEFAULT now()
);


CREATE TABLE users (
  id SERIAL PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) DEFAULT 'user', -- user hoặc admin
  created_at TIMESTAMP DEFAULT now()
);


-- Người thuê
CREATE TABLE tenants (
  id SERIAL PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  identity_no VARCHAR(20),
  created_at TIMESTAMP DEFAULT now()
);

-- Hợp đồng thuê
CREATE TABLE contracts (
  id SERIAL PRIMARY KEY,
  room_id INT NOT NULL REFERENCES rooms(id) ON DELETE CASCADE,
  tenant_id INT NOT NULL REFERENCES tenants(id) ON DELETE CASCADE,
  start_date DATE NOT NULL,
  end_date DATE,
  rent NUMERIC(12,2) NOT NULL,
  created_at TIMESTAMP DEFAULT now()
);

-- Hóa đơn
CREATE TABLE invoices (
  id SERIAL PRIMARY KEY,
  contract_id INT NOT NULL REFERENCES contracts(id) ON DELETE CASCADE,
  month VARCHAR(10) NOT NULL,
  amount NUMERIC(12,2) NOT NULL,
  paid BOOLEAN DEFAULT false,
  created_at TIMESTAMP DEFAULT now()
);
