CREATE DATABASE escola;
USE escola;

CREATE TABLE alunos(
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100)
);

CREATE TABLE cursos(
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100)
);

CREATE TABLE matriculas(
id_aluno INT,
id_curso INT,
PRIMARY KEY(id_aluno,id_curso),
FOREIGN KEY(id_aluno) REFERENCES alunos(id),
FOREIGN KEY(id_curso) REFERENCES cursos(id)
);
