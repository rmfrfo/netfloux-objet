<?php
declare(strict_types=1);
class UserController implements ControllerInterface
{

  private string|null $errorMsg = null;
  private string|null $successMsg = null;
  private UserModel $userModel;
  public function __construct()
  {
    $this->userModel = new UserModel();
  }
  public function manage(
  ): void {
    $action = filter_input(INPUT_GET, "action");

    if ($action === 'signin') {
      $this->showSignIn();
    } else if ($action === 'signup') {
      $this->showSignUp();
    } else if ($action === 'adduser') {
      $this->signUp();
    } else if ($action === 'connectuser') {
      $this->signIn();
    } else if ($action === 'logout') {
      $this->logOut();
    } else {
      header('Location: index.php');
      exit();
    }
  }

  private function showSignIn(): void
  {
    require_once 'src/view/signin.php';
  }

  private function showSignUp(): void
  {
    require_once 'src/view/signup.php';

  }

  private function signUp(): void
  {
    $email = filter_input(INPUT_POST, 'email');
    $username = filter_input(INPUT_POST, 'username');
    $password = filter_input(INPUT_POST, 'password');

    $email = is_string($email) ? trim($email) : '';
    $username = is_string($username) ? trim($username) : '';
    $password = is_string($password) ? $password : '';

    if (empty($email) || empty($username) || empty($password)) {
      $this->errorMsg = 'Veuillez remplir tous les champs';
    } else {
      $userEmail = $this->userModel->getUserByEmail($email);
      $userUsername = $this->userModel->getUserByUsername($username);

      if ($userEmail === null || $userUsername === null) {
        $this->errorMsg = 'Impossible de vérifier et authentifier votre compte.';
      } else if ($userEmail || $userUsername) {
        $this->errorMsg = 'Un utilisateur existe déjà avec ce pseudo ou cet email';
      } else {
        $pswrd = password_hash($password, PASSWORD_DEFAULT);

        $userId = $this->userModel->addUser($email, $pswrd, $username);

        if ($userId !== false) {
          $_SESSION['user'] = [
            'id' => $userId,
            'username' => $username,
            'isAdmin' => false,
          ];
          header('Location: index.php');
          exit();
        }

        $this->errorMsg = "Impossible d'ajouter l'utilisateur";
      }
    }
    $this->showSignUp();
  }

  private function signIn(): void
  {
    $email = filter_input(INPUT_POST, 'email');
    $password = filter_input(INPUT_POST, 'password');

    $email = is_string($email) ? trim($email) : '';
    $password = is_string($password) ? $password : '';

    if (empty($email) || empty($password)) {
      $this->errorMsg = 'Veuillez remplir tous les champs.';
    } else {
      $user = $this->userModel->getUserByEmail($email);
      if ($user === null) {
        $this->errorMsg = 'Impossible de vérifier et authentifier votre compte.';
      } else if (!$user || !password_verify($password, $user['password'])) {
        $this->errorMsg = 'Adresse email ou mot de passe incorrect.';
      } else {

        $_SESSION['user'] = [
          'id' => $user['id'],
          'username' => $user['username'],
          'is_admin' => $user['is_admin'],
        ];

        header('Location: index.php');
        exit();
      }
    }

    $this->showSignIn();
  }

  private function logOut(): void
  {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit();
  }
}