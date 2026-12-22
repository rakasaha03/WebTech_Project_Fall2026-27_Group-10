<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "cinebook";   // general database shared by Admin, Customer and Manager (see cinebook.sql)

    private $conn;
    public function __construct()
    {
        // Return errors instead of throwing, so the checks below work on PHP 8.1+.
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
        {
            die("database connection failed" .$this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }
    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    public function userExist($username, $email)
    {
        $sql = "SELECT id  FROM customers WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function createuser($name, $phone, $email, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO customers (name, phone, email, username, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $phone, $email, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, name, username, password FROM customers WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s",$UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["password"]))
            {
                return $user;
            }
        return null;
    }

    // The logged-in customer's saved details (everything except the password).
    public function getProfile($username)
    {
        $sql = "SELECT id, name, phone, email, username, created_at FROM customers WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $profile = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $profile;
    }

    // Movies with the given status: "now_showing" or "coming_soon".
    public function getMovies($status)
    {
        $sql = "SELECT id, title, image, genre, duration FROM movies WHERE status = ? ORDER BY id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $movies = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $movies;
    }

    // The customer's bookings, matched by account id or by the email they booked with.
    public function getBookings($customerId, $email)
    {
        $sql = "SELECT b.id, m.title, s.show_date, s.show_time, s.hall, b.seats, b.total_amount,
                       b.payment_status, b.booking_status
                FROM bookings b
                JOIN shows s  ON s.id = b.show_id
                JOIN movies m ON m.id = s.movie_id
                WHERE b.customer_id = ? OR b.customer_email = ?
                ORDER BY b.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $customerId, $email);
        $stmt->execute();
        $bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $bookings;
    }

}

?>
