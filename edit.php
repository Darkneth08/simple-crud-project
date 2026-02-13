<?php
require_once 'pdo.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = null;
$error = '';


if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}


if (!$user) {
    header('Location: view.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    
    if (empty($firstname) || empty($lastname)) {
        $error = 'Please fill in all fields';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET firstname = ?, lastname = ? WHERE id = ?");
        if ($stmt->execute([$firstname, $lastname, $id])) {
            header('Location: view.php?updated=1');
            exit;
        } else {
            $error = 'Failed to update user';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Edit User</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="mb-3">
                                <label for="firstname" class="form-label">First Name</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="firstname" 
                                       name="firstname" 
                                       value="<?php echo htmlspecialchars($user['firstname']); ?>" 
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="lastname" class="form-label">Last Name</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="lastname" 
                                       name="lastname" 
                                       value="<?php echo htmlspecialchars($user['lastname']); ?>" 
                                       required>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Update User</button>
                                <a href="view.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>