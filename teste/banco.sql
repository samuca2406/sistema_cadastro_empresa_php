sql
create database banco;
drop database banco; 
use banco;

create table empresa (
id_empresa int key auto_increment, 
funcionarios varchar(60),
departamentos varchar(60),
projetos varchar(60),
clientes varchar(60),
funcionario_projeto varchar(60)
);

select * from empresa;
