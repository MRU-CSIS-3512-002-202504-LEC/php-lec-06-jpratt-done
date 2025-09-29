<?php

require path_to('core/DatabaseHelper.php');

class DatabaseQueries
{
    private $db_helper;

    public function __construct()
    {
        $config = require 'config.php';
        $this->db_helper = new DatabaseHelper($config);
    }

    public function __destruct()
    {
        $this->disconnect();
    }

    public function disconnect()
    {
        $this->db_helper->close_connection();
    }

    // DEMO-01
    public function user_name_by_id($user_id)
    {
        // CONCAT() https://mariadb.com/docs/server/reference/sql-functions/string-functions/concat
        // 👀 SQL has many useful functions. Doing work at this level means you don't
        // have to do it in your code.
        $query = <<<QUERY
            SELECT CONCAT(`FirstName`, ' ', `LastName`) AS `full-name`
            FROM `users`
            WHERE `UserID` = :user_id;
        QUERY;

        return $this->db_helper->run(
            $query,
            [
                ':user_id' => $user_id
            ]
        )->fetch();
    }


    // DEMO-02
    public function users_from($country)
    {
        $query = <<<QUERY
            SELECT CONCAT(`FirstName`, ' ', `LastName`) AS `full-name`
            FROM `users`
            WHERE `Country` = :country; 
        QUERY;

        return $this->db_helper->run(
            $query,
            [
                ':country' => $country
            ]
        )->fetchAll();
    }

    // DEMO-03
    public function users_from_wo_fetchAll($country)
    {
        $query = <<<QUERY
            SELECT CONCAT(`FirstName`, ' ', `LastName`) AS `name`
            FROM `users`
            WHERE `Country` = :country; 
        QUERY;

        return $this->db_helper->run(
            $query,
            [
                ':country' => $country
            ]
        );
    }

    // DEMO-04, 07, 07a
    public function create_new_language($name, $iso)
    {
        $query = <<<QUERY
            INSERT INTO `languages`(`name`,`iso`)
            VALUES (:name, :iso);
        QUERY;

        return $this->db_helper->run(
            $query,
            [
                ':name' => $name,
                ':iso' => $iso
            ]
        );
    }

    // DEMO-05
    public function retrieve_image_from_fixed_id()
    {
        $query = <<<QUERY
            SELECT `Title`
            FROM `imagedetails`
            WHERE `ImageID` = 1;
        QUERY;

        return $this->db_helper->run($query)->fetch();
    }

    // DEMO-05
    public function update_image_title_fixed_id($new_title)
    {
        $query = <<<QUERY
            UPDATE `imagedetails`
            SET `Title` = :new_title
            WHERE `ImageID` = 1;
        QUERY;

        return $this->db_helper->run($query, [':new_title' => $new_title]);
    }

    // DEMO-05a, 06
    public function retrieve_images($num_images)
    {
        $query = <<<QUERY
            SELECT `Title`, `ImageID`
            FROM `imagedetails`
            LIMIT :num_images
        QUERY;


        return $this->db_helper->run(
            $query,
            [
                ':num_images' => $num_images
            ]
        );
    }

    // DEMO-05a
    public function update_image_title($image_id, $new_title)
    {
        $query = <<<QUERY
            UPDATE `imagedetails`
            SET `Title` = :new_title
            WHERE `ImageID` = :image_id;
        QUERY;

        return $this->db_helper->run($query, [':image_id' => $image_id, ':new_title' => $new_title]);
    }

    // DEMO-06
    public function delete_image($image_id)
    {
        $query = <<<QUERY
            DELETE FROM `imagedetails`
            WHERE `ImageID` = :image_id;
        QUERY;

        return $this->db_helper->run(
            $query,
            [
                ':image_id' => $image_id
            ]
        );
    }
}
