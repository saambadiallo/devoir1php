<?php
// bootstrap.php
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
require_once "vendor/autoload.php";
// Create a simple "default" Doctrine ORM configuration for Attributes
$config = ORMSetup::createAttributeMetadataConfig( // on PHP < 8.4, use ORMSetup::createAttributeMetadataConfiguration()
    paths: [__DIR__ . '/app/models'],
    isDevMode: true,
);
// or if you prefer XML
// $config = ORMSetup::createXMLMetadataConfig( // on PHP < 8.4, use ORMSetup::createXMLMetadataConfiguration()
//    paths: [__DIR__ . '/config/xml'],
//    isDevMode: true,
//);
// configuring the database connection
$connexionParam=[
    'driver'   => 'pdo_pgsql',
    'user'     => 'postgres',
    'password' => 'passer',
    'dbname'   => 'bddevoir1.0',
    'host'     => '127.0.0.1',
    'port'     => 5432,
];
$connection = DriverManager::getConnection($connexionParam, $config);
// obtaining the entity manager
$entityManager = new EntityManager($connection, $config);