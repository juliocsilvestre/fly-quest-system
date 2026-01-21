DELETE FROM areas WHERE nome LIKE '%Seguran??a%';

UPDATE areas 
SET nome = 'Zona de Segurança B2' 
WHERE id = 2;
