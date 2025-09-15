create database Axionpadel;
use Axionpadel;

create table usuarios(
    id int auto_increment primary key,
    nombre varchar(50) not null,
    apellidos varchar(50) not null,
    email varchar(50) not null,
    password varchar(50) not null,
);

create table partidos(
    id int auto_increment primary key,
    pista varchar(50) not null,
    fecha datetime not null,
    lugar varchar(50) not null,
    jugador1_id int not null,
    jugador2_id int not null,
    jugador3_id int not null,   
    jugador4_id int not null,
    resultado varchar(50),
    foreign key (jugador1_id) references usuarios(id),
    foreign key (jugador2_id) references usuarios(id),
    foreign key (jugador3_id) references usuarios(id),
    foreign key (jugador4_id) references usuarios(id)
);


insert into usuarios (nombre, apellidos, email, password) values
(1, 'Mikel', 'garay', 'garaymikelaritz@gmail.com', 'password123'),
(2, 'Iñigo', 'Gandara', 'iñigo.gandara@gmail.com', 'password123'),
(3, 'Jon', 'Mendez', 'jon.mendez@gmail.com', 'password123');

