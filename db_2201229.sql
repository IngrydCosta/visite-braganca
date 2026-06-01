
CREATE DATABASE IF NOT EXISTS db_2201229;
USE db_2201229;


CREATE TABLE IF NOT EXISTS atracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50) NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    imagem_url VARCHAR(255) NOT NULL,
    legenda VARCHAR(100) NOT NULL
);


INSERT INTO atracoes (tipo, titulo, descricao, imagem_url, legenda) VALUES 
('MONUMENTO', 'Castelo de Bragança', 'Erguido no séc.XII por D. Sancho I, é um dos castelos mais bem preservados do país. A Torre de Menagem abriga o Museu Militar e oferece a melhor vista da cidade.', '../img/img-atracoes/castelo.png', 'Castelo de Bragança'),
('PATRIMÔNIO', 'Domus Municipalis', 'Único edifício civil de arquitectura românica em toda a Península Ibérica. De planta pentagonal irregular, foi sede da assembleia dos homens-bons da cidadela.', '../img/img-atracoes/domus-municipalis.png', 'Domus Municipalis'),
('RELIGIOSO', 'Sé Catedral', 'Construída no séc. XX no centro novo da cidade, marca o ritmo da vida bragançana. Interior sóbrio, vitrais contemporâneos.', '../img/img-atracoes/se.png', 'Sé Catedral'),
('NATUREZA', 'Parque Natural de Montesinho', '75.000 hectares de serras, lameiros e aldeias preservadas. Habitat do lobo-ibérico, da águia-real e de gente que vive ao ritmo das estações.', '../img/img-atracoes/montesinho.png', 'Parque Natural de Montesinho');
