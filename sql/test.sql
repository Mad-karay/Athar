INSERT INTO User(name,password)
  VALUES
    ( 'ahmed', '123456'),
    ( 'saleh', 'hesoyam'); 

INSERT INTO Project( user_id, title, is_public)
  VALUES
    ( 1, 'Kuta', TRUE),
    ( 1, 'Ahmed Secret', FALSE),
    ( 2, 'Saleh Portfolio', FALSE),
    ( 2, 'Saleh Draft', FALSE);
