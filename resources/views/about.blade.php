
<!DOCTYPE html>
<html lang="en">
<head>
    <title>About Us - MCA Student Portal</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

@include('include.header')

<div class="container-fluid bg-primary text-white text-center py-5">
    <h1>About Us</h1>
    <p class="lead">Know More About MCA Student Portal</p>
</div>

<div class="container mt-5">
    <div class="row align-items-center">

        <div class="col-md-6">
            <h2>Welcome to MCA Student Portal</h2>
            <p>
                MCA Student Portal is an educational website designed
                for students to learn programming languages, database
                management and web development.
            </p>
            <p>
                Our main goal is to provide simple and easy tutorials
                that help students improve their technical knowledge
                and programming skills.
            </p>
        </div>

        <div class="col-md-6">
            <div class="bg-light p-4 rounded shadow">
                <h3 class="text-primary">Our Mission</h3>
                <p>
                    To make learning easy, practical and accessible
                    for every student through simple tutorials
                    and useful study materials.
                </p>
            </div>
        </div>

    </div>
</div>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-4">What We Provide</h2>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-primary">Programming Tutorials</h4>
                    <p>Learn C, Java, PHP and other programming languages.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-primary">Web Development</h4>
                    <p>Learn HTML, CSS, Bootstrap, JavaScript and Laravel.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h4 class="text-primary">Study Materials</h4>
                    <p>Get useful notes, examples and practical programs.</p>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
