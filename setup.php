<?php
//startup

function load($className){
    require_once($className . ".php");
}
spl_autoload_register("load");
    $conn = db::connect();
//$conn->exe("SET default_storage_engine=INNODB;");
    $conn->exe("CREATE DATABASE IF NOT EXISTS `shop` COLLATE 'utf8_general_ci'");
    $conn->exe("USE `shop`");
    $conn->exe("CREATE TABLE IF NOT EXISTS `user`(
                `id` INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
                `name` VARCHAR(20),
                `family_name` VARCHAR(30),
                `email` VARCHAR(30) UNIQUE,
                `username` TEXT NOT NULL,
                `password` TEXT NOT NULL ,
                `role` VARCHAR(20) NULL DEFAULT 'customer',
                `birthday` DATE NULL,
                `gender` VARCHAR(10) NULL,
                `phone_number` TEXT NULL,
                `country` TEXT NULL,
                `address` TEXT NULL,
                `last_login` DATETIME NULL
            );
        ");
    $conn->insert("INSERT INTO `user` (`name`,`family_name`,`email`,`username`,`password`,`role`,`phone_number`) VALUES ('kamyar','nadarkhani','k.nadarkhani@gmail.com','knd8412','202cb962ac59075b964b07152d234b70','admin','09022227904');");

    $conn->exe("CREATE TABLE IF NOT EXISTS `brand`(
                `id` INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
                `name` VARCHAR(50) UNIQUE,
                `isdelete` INT(1) DEFAULT 0 ,
                `isactive` INT(1) DEFAULT 1
            );  
        ");
$conn->insert("INSERT INTO `brand` (`name`) VALUES ('Lenovo');");

$conn->exe("CREATE TABLE IF NOT EXISTS `product`(
                `id` INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
                `name` VARCHAR(50),
                `color` VARCHAR(30) NULL,
                `weight` VARCHAR(20) NULL,
                `price` FLOAT NOT NULL,
                `brand` INT NOT NULL,  
                `qty` INT NULL DEFAULT 0,
                `create_date` DATETIME DEFAULT NOW(),
                `modified_date` DATETIME DEFAULT NOW(),
                `isdelete` INT(1) DEFAULT 0 ,
                `isactive` INT(1) DEFAULT 1,
                FOREIGN KEY (`brand`) REFERENCES `brand` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            );
        ");
$conn->insert("INSERT INTO `product` (`name`,`color`,`price`,`brand`,`qty`) VALUES ('Lenovo IP330','black','2000000','1','8');");

$conn->exe("CREATE TABLE IF NOT EXISTS `image`(
                `id` INT PRIMARY KEY AUTO_INCREMENT,
                `name` VARCHAR(50) UNIQUE,
                `src` VARCHAR(255),                
                `alt` VARCHAR(255) NULL,
                `desc` TEXT NULL,
                `isdelete` INT(1) DEFAULT 0 ,
                `isactive` INT(1) DEFAULT 1 ,
                `create_date` DATETIME DEFAULT NOW(),
                `modified_date` DATETIME DEFAULT NOW(),
                `product_id` INT NULL,
                FOREIGN KEY (`product_id`) REFERENCES `product`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
            );
        ");

    $conn->exe("CREATE TABLE IF NOT EXISTS `recipt`(
                `id` INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
                `user_id` INT NOT NULL,
                `price` FLOAT NOT NULL,
                `date` DATETIME DEFAULT NOW(),
                FOREIGN KEY(`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
            );
        ");
    $conn->exe("CREATE TABLE IF NOT EXISTS `order`(
	            `id` INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
	            `recipt_id` INT NULL,
	            `user_id` INT NOT NULL,
                `product_id` INT NOT NULL,
                `qty` INT NOT NULL,
                `status` VARCHAR(50) DEFAULT 'in the cart',
                `create_date` DATETIME DEFAULT NOW(),
                FOREIGN KEY (`recipt_id`) REFERENCES `recipt`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`product_id`) REFERENCES `product`(`id`) ON DELETE CASCADE
);");
?>