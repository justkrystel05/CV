<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CV Builder</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h1>CV Builder</h1>

  <form action="generate_cv.php" method="POST" enctype="multipart/form-data">

    <label>Full Name</label>
    <input type="text" name="name" required placeholder="Juan Dela Cruz">

    <label>Email</label>
    <input type="email" name="email" required placeholder="juan@email.com">

    <label>Phone</label>
    <input type="text" name="phone" required placeholder="+63 912 345 6789">

    <label>Address</label>
    <input type="text" name="address" required placeholder="Iloilo, Philippines">

    <label>Position</label>
    <input type="text" name="position" required placeholder="Web Developer">

    <label>Profile Summary</label>
    <textarea name="summary" required placeholder="Motivated web developer with 3 years of experience."></textarea>

    <h3>Education</h3>
    <input type="text" name="school" required placeholder="University Name">
    <input type="text" name="edu_dates" required placeholder="2020 - 2024">
    <textarea name="edu_details" required placeholder="Graduated Cum Laude, Dean's List"></textarea>

    <h3>Work Experience</h3>
    <input type="text" name="company" required placeholder="Company Name">
    <input type="text" name="exp_dates" required placeholder="2023 - Present">
    <textarea name="exp_details" required placeholder="Developed websites using PHP and React."></textarea>

    <label>Skills (one per line)</label>
    <textarea name="skills" required placeholder="HTML
CSS
JavaScript
PHP"></textarea>

    <label>Profile Picture</label>
    <input type="file" name="profile_picture" required>

    <button type="submit">Generate CV</button>

  </form>
</div>

</body>
</html>