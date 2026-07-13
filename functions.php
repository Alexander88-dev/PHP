<?php
    require_once 'db.php';

    function readUsers(){
        $pdo = getDb();

        $sql = "SELECT * FROM users ORDER BY id DESC";

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll();
    }

    function findUserById(int $id)
    {
        $pdo = getDb();

        $sql = "SELECT * FROM users WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute(["id" => $id]);

        $user = $stmt->fetch();

        if($user === false)
        {
            return null;
        }

        return $user;
    }

    function findUserByLogin(string $login)
    {
        $pdo = getDb();

        $sql = "SELECT * FROM users WHERE login = :login";

        $stmt = $pdo->prepare($sql);

        $stmt->execute(["login" => $login]);

        $user = $stmt->fetch();

        if($user === false)
        {
            return null;
        }

        return $user;
    }

    function checkUser(string $login, string $password)
    {
        $user = findUserByLogin($login);

        if ($user === null)
        {
            return false;
        }
        
        return password_verify($password, $user["password"]);
    }

    function addUser(array $user)
    {
        $pdo = getDb();

        $sql = "
            INSERT INTO users (login, password, email, name, age, city)
            VALUES (:login, :password, :email, :name, :age, :city)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "login" => $user['login'],
            "password" => $user['password'],
            "email" => $user['email'],
            "name" => $user['name'],
            "age" => $user['age'],
            "city" => $user['city']
        ]);
    }

    function updateUser(array $user)
    {
        $pdo = getDb();

        $sql = "
            UPDATE users
            SET
                login = :login,
                email =:email,
                name = :name,
                age = :age,
                city = :city,
            WHERE id = :id
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "id" => $user['id'],
            "login" => $user['login'],
            "email" => $user['email'],
            "name" => $user['name'],
            "age" => $user['age'],
            "city" => $user['city']
        ]);
    }

    function deleteUser(int $id)
    {
        $pdo = getDb();

        $sql = "DELETE FROM users WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "id" => $id
        ]);
    }

    function isAuth()
    {
        return isset($_SESSION["login"]);
    }

    function getCurrentUser()
    {
        if (!isAuth())
        {
            return null;
        }
        return findUserByLogin($_SESSION["login"]);
    }
    function searchUserByCity(string $city)
    {
        $pdo = getDb();

        $sql = "SELECT * 
        FROM users
        WHERE cuty LIKE :city
        ORDER BY if DESC";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "city" => "%" . $city . "%" 
        ]);

        return $stmt-> fetchAll();
    }
    
    function updateUserPassword(int $id, string $passwordHash)
    {
        $pdo = getDb();

        $sql = "
        UPDATE users
        SET passwoed = :password
        WHERE id = :id
        ";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "psaaword" => $passwordHash,
            "id" => $id
        ]);

        return $stmt-> fetchAll();
    }
?>