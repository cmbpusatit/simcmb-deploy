<?php
require_once 'vendor/autoload.php';

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\App;

class TicketNotificationServer implements MessageComponentInterface {
    protected $clients;
    protected $users;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->users = array();
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        echo "New connection! ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        $data = json_decode($msg, true);
        
        if ($data['type'] === 'auth') {
            // Map user login to connection
            $this->users[$data['user']] = $from;
            echo "User {$data['user']} authenticated\n";
        }
        
        if ($data['type'] === 'notification') {
            $this->sendToTargetUsers($data);
        }
    }

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
        // Remove user mapping
        foreach ($this->users as $user => $connection) {
            if ($connection === $conn) {
                unset($this->users[$user]);
                break;
            }
        }
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }

    private function sendToTargetUsers($data) {
        $targetUsers = array('RachmanS', 'developer', 'admin_it');
        
        foreach ($targetUsers as $user) {
            if (isset($this->users[$user])) {
                $this->users[$user]->send(json_encode($data));
            }
        }
    }
}

$app = new App('localhost', 8080);
$app->route('/notifications', new TicketNotificationServer, array('*'));
$app->run();