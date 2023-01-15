DROP DATABASE IF EXISTS `lostdogsandcats`;
create database lostdogsandcats;
use lostdogsandcats;

create table user_group1 (
    user_id int(10) not null auto_increment, 
    fname varchar(100), 
    lname varchar(100), 
    user_address varchar(100),
    user_birth date,
    user_age int(3),
    user_tel varchar(20),
    user_email varchar(100),  
    password varchar(100) not null,
    user_role varchar(100) not null,
    created_at timestamp default current_timestamp, 
    primary key(user_id)
);

DROP TABLE if exists cat;
create table cat (
    cat_id int(10) not null auto_increment, 
    cat_name varchar(30), 
    cat_breeds varchar(30), 
    cat_gender varchar(6) check (cat_gender in ('ผู้', 'เมีย')), 
    cat_characteristic varchar(200), 
    cat_address varchar(100),
    cat_subdistrict varchar(50), 
    cat_district varchar(50),
    cat_province varchar(50),
    cat_lostdate date, 
    cat_date varchar(2), 
    cat_month varchar(2), 
    cat_year varchar(4),
    cat_tel varchar(20),
    cat_stat varchar(20) DEFAULT 'สูญหาย' check (cat_stat in ('สูญหาย', 'พบแล้ว')), 
    cat_img varchar(255),
    user_id int(10), 
    primary key(cat_id), 
    foreign key(user_id) references user_group1(user_id)
);

DROP TABLE if exists institute;
create table institute (
    i_id int(2) not null auto_increment, 
    i_name varchar(100), 
    i_desc varchar(300),
    i_address varchar(100),
    i_tel varchar(20), 
    i_email varchar(100), 
    user_id int(4), 
    primary key(i_id), 
    foreign key(user_id) references user_group1(user_id)
);

create table breed (
    breed_id int(2) not null auto_increment, 
    breed_name varchar(100),
    primary key(breed_id)
)

DROP TABLE if exists cat;
DROP TABLE if exists institute;
drop table if exists user_group1;

-- create table user_account (ua_id int not null auto_increment, username varchar(100) not null, password varchar(100) not null, role char(1) DEFAULT '1' check (role in ('1', '2')), primary key(ua_id), foreign key(username) references user_group1(username), foreign key(password) references user_group1(password));
-- create table admin (
--     ad_id int(4) not null auto_increment, 
--     ad_fname varchar(100), 
--     ad_lname varchar(100), 
--     ad_address varchar(100), 
--     ad_tel varchar(20), 
--     ad_email varchar(100), 
--     primary key(ad_id)
-- );

-- create table dog (
--     dog_id int not null auto_increment, 
--     dog_name varchar(30), 
--     dog_breeds varchar(30), 
--     dog_gender varchar(6) check (dog_gender in ('ผู้', 'เมีย')), 
--     dog_characteristic varchar(200), 
--     dog_address varchar(100), 
--     dog_subdistrict varchar(50),
--     dog_district varchar(50), 
--     dog_province varchar(50),
--     dog_date char(2), 
--     dog_month varchar(20), 
--     dog_year decimal(4,0),
--     dog_tel varchar(20),
--     dog_stat varchar(20) DEFAULT 'สูญหาย' check (dog_stat in ('สูญหาย', 'พบแล้ว')), 
--     user_id int(10), 
--     ad_id int(4), 
--     primary key(dog_id), 
--     foreign key(user_id) references user_group1(user_id), 
--     foreign key(ad_id) references admin(ad_id)
-- );


-- admin
-- INSERT INTO user_group1(fname, lname, user_address, user_tel, user_email, password) 
--                 VALUES('ธนธร', 'เพชรมุณี', '88 ถ.ดวงจันทร์', '0982011111', 
--                        '6210210636@psu.ac.th', '12345');

-- user
-- INSERT INTO user_group1(fname, lname, user_address, user_tel, user_email, password) 
--                 VALUES('ปวันรัตน์', 'มวย', '17/4 หมู่ 5 ถ.บำรุงราษฎร์ ต.พิบูลสงคราม อ.เมือง จ.เชียงราย 51000', '0948985733', 
--                        'pawannarat_m@gmail.com', '12345');
-- INSERT INTO user_group1(fname, lname, user_address, user_tel, user_email, password) 
--                 VALUES('อุษา', 'มณี', '89 ถ.ดวงจันทร์', '0952011111', 
--                        'usa_m@gmail.com', '12345');



-- INSERT INTO cat(cat_name, cat_breeds, cat_gender, cat_characteristic, cat_address, 
--                 cat_subdistrict, cat_district, cat_province, cat_date, cat_month, 
--                 cat_year, cat_tel) 
--                 VALUES('โมจิ', 'ขาวมณี', 'เมีย', 'สมบูรณ์ ขนสีขาว หูสั้น', 'หมู่ 5',
--                         'สำเภาล่ม', 'สำเภาล่ม', 'พระนครศรีอยุธยา', '31', 'กรกฎาคม', '2022', '0920000000');



