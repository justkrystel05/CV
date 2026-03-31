<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$position = $_POST['position'];
$summary = $_POST['summary'];
$school = $_POST['school'];
$edu_dates = $_POST['edu_dates'];
$edu_details = $_POST['edu_details'];
$company = $_POST['company'];
$exp_dates = $_POST['exp_dates'];
$exp_details = $_POST['exp_details'];
$skills = $_POST['skills'];

$uploadDir = "uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir);

$profilePicture = "";
if ($_FILES['profile_picture']['error'] === 0) {
    $fileName = time() . "_" . $_FILES['profile_picture']['name'];
    $target = $uploadDir . $fileName;
    move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target);
    $profilePicture = $target;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($name); ?> - CV</title>
<link rel="stylesheet" href="cv_style.css">
</head>
<body>

<div class="cv">

  <div class="left">
    <?php if($profilePicture): ?>
      <img src="<?php echo $profilePicture; ?>" class="profile-pic">
    <?php endif; ?>

    <h2>Contact</h2>
    <p><?php echo $phone; ?></p>
    <p><?php echo $email; ?></p>
    <p><?php echo $address; ?></p>

    <h2>Skills</h2>
    <ul>
    <?php
      $skill_list = explode("\n", $skills);
      foreach($skill_list as $skill){
        if(trim($skill) !== ''){
          echo "<li>".htmlspecialchars($skill)."</li>";
        }
      }
    ?>
    </ul>
  </div>

  <div class="right">
    <h1><?php echo $name; ?></h1>
    <p class="position"><?php echo $position; ?></p>

    <div class="section">
      <h2>Profile Summary</h2>
      <p><?php echo nl2br($summary); ?></p>
    </div>

    <div class="section">
      <h2>Work Experience</h2>
      <p><strong><?php echo $company; ?></strong> (<?php echo $exp_dates; ?>)</p>
      <p><?php echo nl2br($exp_details); ?></p>
    </div>

    <div class="section">
      <h2>Education</h2>
      <p><strong><?php echo $school; ?></strong> (<?php echo $edu_dates; ?>)</p>
      <p><?php echo nl2br($edu_details); ?></p>
    </div>
  </div>

</div>

</body>
</html>