INSERT INTO Users(name,password_hash)
  VALUES
    ( 'ahmed', '$2y$10$nvNJHiJg0WGvWUJoYlb15eoK20DSsmsCnQ6BLSI9l96kp9oyOcGUW'), -- 123456
    ( 'saleh', '$2a$12$y5NFd7lUXC4FhWFaoUQkde.pXVoK9BXS3kZGhqAekg2jmwmbBIiK2'); -- hesoyam 

INSERT INTO Projects( user_id, title, is_public)
  VALUES
    ( 1, 'Kuta', TRUE),
    ( 1, 'Ahmed Secret', FALSE),
    ( 2, 'Saleh Portfolio', FALSE),
    ( 2, 'Saleh Draft', FALSE);
