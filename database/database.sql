DROP TABLE IF EXISTS Account;
DROP TABLE IF EXISTS User;
DROP TABLE IF EXISTS Freelancer;
DROP TABLE IF EXISTS Admin;
DROP TABLE IF EXISTS Service;
DROP TABLE IF EXISTS Category;
DROP TABLE IF EXISTS Review;
DROP TABLE IF EXISTS Payment;
DROP TABLE IF EXISTS Message;
DROP TABLE IF EXISTS Freelancer_skills;
DROP TABLE IF EXISTS Service_img;


CREATE TABLE Account (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    username TEXT NOT NULL,
    password TEXT NOT NULL,
    phone INTEGER,
    picture TEXT NOT NULL DEFAULT 'profile_icon.jpg'
);

CREATE TABLE User (
    accountID INTEGER PRIMARY KEY,
    FOREIGN KEY (accountID) REFERENCES Account(id) ON DELETE CASCADE
);

CREATE TABLE Freelancer (
    accountID INTEGER PRIMARY KEY,
    bio TEXT,
    FOREIGN KEY (accountID) REFERENCES Account(id) ON DELETE CASCADE
);

CREATE TABLE Admin (
    accountID INTEGER PRIMARY KEY,
    FOREIGN KEY (accountID) REFERENCES Account(id) ON DELETE CASCADE
);

CREATE TABLE Service (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    price INTEGER NOT NULL,
    description TEXT,
    delTime TIME,
    owner INTEGER NOT NULL,
    categoryID INTEGER NOT NULL,
    FOREIGN KEY (owner) REFERENCES Account(id) ON DELETE CASCADE,
    FOREIGN KEY (categoryID) REFERENCES Category(id) ON DELETE CASCADE
);

CREATE TABLE Category (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL
);

CREATE TABLE Review (
    userID INTEGER NOT NULL,
    serviceID INTEGER NOT NULL,
    rating INTEGER NOT NULL CHECK (rating >= 1 AND rating <= 5),
    description TEXT NOT NULL,
    PRIMARY KEY (userID, serviceID),
    FOREIGN KEY (userID) REFERENCES User(accountID) ON DELETE CASCADE,
    FOREIGN KEY (serviceID) REFERENCES Service(id) ON DELETE CASCADE
);

CREATE TABLE Message (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    sender_id INTEGER NOT NULL,
    receiver_id INTEGER NOT NULL,
    request_id INTEGER NOT NULL,
    content TEXT NOT NULL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES Account(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES Account(id) ON DELETE CASCADE,
    FOREIGN KEY (request_id) REFERENCES Payment(id) ON DELETE CASCADE
);

CREATE TABLE Payment (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    userID INTEGER NOT NULL,
    serviceID INTEGER NOT NULL,
    orderDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    status TEXT DEFAULT 'pending', 
    FOREIGN KEY (userID) REFERENCES User(accountID) ON DELETE CASCADE,
    FOREIGN KEY (serviceID) REFERENCES Service(id) ON DELETE CASCADE
);

CREATE TABLE Freelancer_skills (
    freelancerId INTEGER NOT NULL,
    categoryId INTEGER NOT NULL,
    FOREIGN KEY(freelancerId) REFERENCES Freelancer(accountID) ON DELETE CASCADE,
    FOREIGN KEY(categoryId) REFERENCES Category(id) ON DELETE CASCADE,
    PRIMARY KEY (freelancerId, categoryId)
);

CREATE TABLE Service_img (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    service_id INTEGER NOT NULL,
    extension TEXT NOT NULL,
    FOREIGN KEY (service_id) REFERENCES Service(id) ON DELETE CASCADE
);

INSERT INTO Account(id, name, email, username, password, phone) VALUES
(1, 'João Gomes', 'joaogomes@gmail.com', 'joaogomes1', '$2b$12$IiDb/3JMkCfD8RabULdAEuhmtkWhUhYFViNFgDSQGsguqTnMvA6qe', 912345678),
(2, 'Filipe Ferreira', 'filipeferreira@gmail.com', 'filipeferreira1975', '$2b$12$cwzfWLmT5W65R/A5JJvdle.vW8QRYfoCWkehVX5dtHFzhLuf1YOvm', 922345678),
(3, 'Cristina Dias', 'cristinadias@gmail.com', 'crispinto', '$2b$12$9ZvrsFiw2zOw31BgdJ1rYOgVSHFy9QONkmbdu/SKlMIiGNTLwEu4q', 932345678),
(4, 'Joana Pinto', 'joanapinto@gmail.com', 'joana_pinto12', '$2b$12$5AQ2DxHJefq5eHeNI0gXrulobIvU7rZDd9kJZPnimcj2TizWvtDLG', 911345678),
(5, 'Sebastião Ventura', 'sebasventura@gmail.com', 'sebasventura', '$2b$12$cycemaE90POm4zEcUnwV.er8uXfApSLcccICsFlSUWKZBz9MxpWzq', 913345678),
(6, 'Sérgio Cavaco', 'sercavaco@gmail.com', 'cavaco_sergio', '$2b$12$VWJAHssliV2qzvLD0To.fu5dzfgAYoXuzgTJdT/cjbuuknCdLQyqy', 914345678),
(7, 'João Lopes', 'joaopes@gmail.com', 'joao_lopes', '$2b$12$5hbG6Q41iXwnEICMHguSGOhFbvDDRZzx.9eozpmKNQdcOD.V8ZEsO', 915345678),
(8, 'Carla Teixeira', 'carlateix@gmail.com', 'carlateixeira', '$2b$12$PHpk//pkecNOh3eE7jepaO8C1R5SFFJNTRyr.4fyLliDJ3zoH1O7K', 916345678),
(9, 'Rubén Dias', 'rubsdias@gmail.com', 'ruben123', '$2b$12$nT/bts0SX77vCbRDthIibO.32hEyP8VZvHEWx3sgpUTa31/NkgQCm', 917345678),
(10, 'Sara Neves', 'sarasnow@gmail.com', 'saraneves11', '$2b$12$XsBbjqq5ecKAPZSr6lbcP..QQL4SNam5RJXqM75iYgRVedrNxYWXC', 918345678),
(11, 'Bernardo Pereira', 'bernasperei@gmail.com', 'bernas34', '$2b$12$EwmZCzgC4w5m0M6JsHp3Z.gn1XQva1OuLSZn2jWTwOH3AWCx4dVlO', 912345672),
(12, 'Beatriz Costa', 'beacosta@gmail.com', 'beatrizcosta', '$2b$12$YyXO72EiythXt1U4HtZEuu53y4cnkHgMaAvUnLAYH.68XSTZT8qlS', 912345673),
(13, 'Maria Ferreira', 'maryferrs@gmail.com', 'mariaferreira', '$2b$12$mxvxJdI2TuEjxMyaEs49e.rQlGYDcbxxPWjq7RPRZwHpwPextztMy', 912345674),
(14, 'Jerónimo Silva', 'jeronimos@gmail.com', 'jeronimo1893', '$2b$12$RNfJaXtkQhcj4DANapeJdOae4gOM0V9JdowChFiQSaOpdwjnvIj8.', 912345675),
(15, 'Albina Tavares', 'albinatava@gmail.com', 'binatavares', '$2b$12$DnoiStUiGnRkREtemvHxB.E5lwY7qUDbaLHPUG0N1Km5DyqsYKPIy', 912345676),
(16, 'Alfredo Cerqueira', 'fredocerqueira@gmail.com', 'alfredocerqueira', '$2b$12$Izproi0xsyBAEqp90PPL7eNTbWiPyYEqriO8PV4FrA0xDO0WmhLyq', 912345677),
(17, 'João Salgado', 'joaosalgado@gmail.com', 'joaosalgado', '$2b$12$NiYrXyzVs8ay4QcA8pNLRuTmpJ3bKozm48I.U1W/QudLcBYHKLZJq', 912345679),
(18, 'Josefina Sócrates', 'finasocrates@gmail.com', 'josefinaso', '$2b$12$XEnTE2z.RZN.sPOxESixx.E5QvJs17yOy6agUPvmQS362fbiRrHWm', 912365671),
(19, 'Andreia Figueira', 'andreiaaaaaa@gmail.com', 'andreia_figueira', '$2b$12$DgFcFhlrWW3DqSxgt7yw1uTwtcoXwP/9zvBaSRzaNkLI8dosXHyli', 912395678),
(20, 'Renato Castro', 'renacastro@gmail.com', 'renato_castro', '$2b$12$UMbAWGucsMLc6sWIPr8FHuvRNxyZQ5WVzaxYHJeV.MElg8Qydnm6i', 912645678),
(21, 'temp', 'temp@temp', 'temp', '$2b$12$Yt.gxaR65ygsPqDiT/wmQuwMSxd0FPkS0eiTD5c17lMEaao/l04QK', 912265948);

/*
INSERT INTO Account(id, name, email,username , password, phone) VALUES
(1, 'João Gomes', 'joaogomes@gmail.com', 'joaogomes1' ,'pass2356', 912345678),
(2, 'Filipe Ferreira', 'filipeferreira@gmail.com','filipeferreira1975' ,'pass43567', 922345678),
(3, 'Cristina Dias', 'cristinadias@gmail.com', 'crispinto', 'pass3336', 932345678),
(4, 'Joana Pinto', 'joanapinto@gmail.com', 'joana_pinto12', 'pass1246', 911345678),
(5, 'Sebastião Ventura', 'sebasventura@gmail.com', 'sebasventura', 'pass4444', 913345678),
(6, 'Sérgio Cavaco', 'sercavaco@gmail.com','cavaco_sergio' ,'sc1243', 914345678),
(7, 'João Lopes', 'joaopes@gmail.com', 'joao_lopes','pass231256', 915345678),
(8, 'Carla Teixeira', 'carlateix@gmail.com','carlateixeira' ,'pass235566', 916345678),
(9, 'Rubén Dias', 'rubsdias@gmail.com', 'ruben123' ,'rdias1234', 917345678),
(10, 'Sara Neves', 'sarasnow@gmail.com', 'saraneves11','pass56', 918345678),
(11, 'Bernardo Pereira', 'bernasperei@gmail.com', 'bernas34','pa1223', 912345672),
(12, 'Beatriz Costa', 'beacosta@gmail.com', 'beatrizcosta', 'pa1234556', 912345673),
(13, 'Maria Ferreira', 'maryferrs@gmail.com', 'mariaferreira', 'pa123456', 912345674),
(14, 'Jerónimo Silva', 'jeronimos@gmail.com', 'jeronimo1893', 'pass123', 912345675),
(15, 'Albina Tavares', 'albinatava@gmail.com', 'binatavares','p123456', 912345676),
(16, 'Alfredo Cerqueira', 'fredocerqueira@gmail.com', 'alfredocerqueira', 'pas464856', 912345677),
(17, 'João Salgado', 'joaosalgado@gmail.com', 'joaosalgado', 'pa12er42356', 912345679),
(18, 'Josefina Sócrates', 'finasocrates@gmail.com','josefinaso', 'pass2323ergbnh56', 912365671),
(19, 'Andreia Figueira', 'andreiaaaaaa@gmail.com', 'andreia_figueira', 'pass235334445676', 912395678),
(20, 'Renato Castro', 'renacastro@gmail.com', 'renato_castro', 'pass23223456756', 912645678),
(21, 'temp', 'temp@temp', 'temp' ,'temp', 912265948);
*/

INSERT INTO User(accountID) VALUES
(1),
(2),
(3),
(4),
(5),
(6),
(7),
(8),
(9),
(10),
(11),
(12),
(13),
(14),
(15),
(16),
(17),
(18),
(19),
(20),
(21);


INSERT INTO Freelancer(accountID, bio) VALUES
(1, 'Designer gráfico com 5 anos de experiência.'),
(2, 'Programador especializado em PHP e Javascript.'),
(3, 'Copywriter e tradutora freelance.'),
(6, 'Especialista em redes sociais e SEO.'),
(7, 'Desenvolvedor frontend e UI/UX designer.'),
(9, 'Fotógrafo profissional e editor de vídeo.'),
(10, 'Produtora de conteúdos multimédia.'),
(13, 'Tradutora e revisora experiente.'),
(15, 'Especialista em marketing digital.'),
(17, 'Desenvolvedor de apps móveis.');



INSERT INTO Admin(accountID) VALUES
(4),
(12),
(18);



INSERT INTO Category (id, name, description) VALUES
(1, 'Development & IT', 'Software development, IT support, and digital infrastructure services.'),
(2, 'Creative & Design', 'Graphic design, UI/UX, branding, and visual content creation.'),
(3, 'Marketing & Sales', 'Digital marketing strategies, advertising, and sales optimization.'),
(4, 'Writing & Translation', 'Professional writing, editing, and multilingual translation services.'),
(5, 'Audio & Music', 'Audio production, music composition, voice-over, and sound design.'),
(6, 'AI, Data & Tech', 'AI solutions, data analysis, automation, and emerging technologies.'),
(7, 'Business & Finance', 'Business planning, finance management, consulting, and strategy.'),
(8, 'Education & Training', 'Learning content creation, tutoring, and professional development.');



INSERT INTO Service (id, name, price, description, delTime, owner, categoryID) VALUES
(1, 'Criação de logotipo profissional', 40, 'Design de logotipo para a tua marca.', '02:00', 1, 2),
(2, 'Website responsivo em PHP', 120, 'Criação de site em PHP com base de dados.', '04:00', 2, 1),
(3, 'Tradução EN-PT de textos técnicos', 30, 'Tradução profissional de documentos.', '01:00', 3, 4),
(4, 'Gestão de redes sociais', 50, 'Gestão de conteúdos para Instagram e Facebook.', '03:00', 6, 3),
(5, 'Design UI para aplicações móveis', 80, 'Protótipos modernos e funcionais.', '02:30', 7, 2),
(6, 'Edição de vídeo promocional', 60, 'Vídeos publicitários editados em alta qualidade.', '03:30', 9, 2),
(7, 'Sessão fotográfica profissional', 100, 'Fotografia de produtos ou retratos.', '05:00', 9, 2),
(8, 'Revisão de textos académicos', 25, 'Correção gramatical e formatação.', '01:30', 13, 4),
(9, 'Campanhas Google Ads', 70, 'Criação e otimização de campanhas.', '02:00', 15, 3),
(10, 'App Android com base em SQLite', 130, 'Aplicação com base de dados local.', '06:00', 17, 1),
(11, 'Music Engeneering', 60, 'Music mastering all the way to full song.', '12:00', 9, 5),
(12, 'Voice over', 20, 'Professional voice over of any text.', '04:00', 9, 5),
(13, 'Modelo de Machine Learning personalizado', 150, 'Criação de modelo preditivo com os teus dados.', '08:00', 9, 6),
(14, 'Análise de dados com Python', 90, 'Relatórios detalhados com visualizações e insights.', '05:00', 7, 6),
(15, 'Automatização de tarefas com scripts', 70, 'Criação de scripts para automatizar processos repetitivos.', '03:00', 2, 6),
(16, 'Plano de negócios completo', 120, 'Plano estratégico para startups ou negócios existentes.', '06:00', 10, 7),
(17, 'Consultoria financeira', 80, 'Análise e orientação sobre gestão financeira.', '04:00', 15, 7),
(18, 'Estudo de mercado detalhado', 100, 'Pesquisa e análise de mercado para apoiar decisões.', '05:30', 8, 7),
(19, 'Explicações de matemática online', 25, 'Sessões individuais para ensino secundário ou superior.', '01:30', 17, 8),
(20, 'Curso de introdução à programação', 60, 'Aulas gravadas e materiais para iniciantes.', '04:00', 3, 8),
(21, 'Revisão e feedback de trabalhos académicos', 30, 'Sugestões construtivas e correções detalhadas.', '02:00', 17, 8);




INSERT INTO Payment (userID, serviceID, status) VALUES
(5, 1, 'completed'),
(8, 2, 'completed'),
(14, 6, 'completed'),
(16, 7, 'completed'),
(11, 8, 'completed'),
(19, 9, 'completed'),
(20, 10, 'completed');



INSERT INTO Message (sender_id, receiver_id, request_id, content) VALUES
(5, 1, 1, 'Olá! Pode entregar até sexta?'),
(1, 5, 1, 'Claro que sim.'),
(8, 2, 2, 'Consegue fazer checkout em 3 dias?'),
(2, 8, 2, 'Vou tentar o meu melhor'),
(14, 9, 6, 'Qual é a duração total do vídeo?'),
(9, 14, 6, 'Ficou com cerca de 15 min'),
(16, 9, 7, 'Inclui edição de cor?'),
(9, 16, 7, 'Sim.'),
(11, 13, 8, 'Faz revisão com normas APA?'),
(13, 11, 8, 'Posso fazer sim.'),
(19, 15, 9, 'Posso pedir relatório da campanha?'),
(15, 19, 9, 'Sim, irei tratar disso.'),
(20, 17, 10, 'A app pode ter login de utilizador?'),
(17, 20, 10, 'Pode sim.');



INSERT INTO Review (userID, serviceID, rating, description) VALUES
(5, 1, 5, 'Excelente trabalho!'),
(8, 2, 4, 'Site muito bem feito e seguro.'),
(14, 6, 5, 'Vídeo editado com grande qualidade.'),
(16, 7, 4, 'Fotos profissionais e entrega muito rápida.'),
(11, 8, 5, 'Textos corrigidos com atenção, tal como eu desejava.'),
(19, 9, 4, 'Gostei muito.'),
(20, 10, 5, 'App funcional e rápida!');



INSERT INTO Freelancer_skills (freelancerId, categoryId) VALUES
(1, 2),
(2, 1),
(3, 4),
(6, 3),
(7, 1),
(7, 2),
(9, 2),
(10, 2),
(10, 5),
(13, 4),
(15, 3),
(17, 1),
(17, 6);
