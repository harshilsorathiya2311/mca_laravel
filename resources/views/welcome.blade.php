
<!DOCTYPE html>
<html lang="en">
<head>
    <title>MCA Student Home Page</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

@include('include.header')

<div class="container-fluid bg-primary text-white text-center py-5">
    <h1>Welcome to MCA Student Portal</h1>
    <p class="lead">Learn Programming, Database and Web Development</p>
    <a href="#tutorials" class="btn btn-light mt-3">Explore Tutorials</a>
</div>

<div class="container mt-5">
    <h2 class="text-center">About Our Website</h2>
    <p class="text-center text-muted">
        This website is designed for MCA students to learn programming
        languages, web development and database management easily.
    </p>
</div>

<div class="container mt-5" id="tutorials">
    <h2 class="text-center mb-4">Our Tutorials</h2>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <h4 class="card-title">C Programming</h4>
                    <p class="card-text">
                        Learn basic C programming, loops, arrays,
                        functions and pointers.
                    </p>
                    <a href="#" class="btn btn-primary">Learn More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <h4 class="card-title">Java Programming</h4>
                    <p class="card-text">
                        Learn Java basics, OOP concepts,
                        inheritance and exception handling.
                    </p>
                    <a href="#" class="btn btn-primary">Learn More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <h4 class="card-title">Web Development</h4>
                    <p class="card-text">
                        Learn HTML, CSS, Bootstrap, JavaScript
                        and Laravel.
                    </p>
                    <a href="#" class="btn btn-primary">Learn More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <h4 class="card-title">Database Management</h4>
                    <p class="card-text">
                        Learn SQL queries, joins, normalization
                        and database concepts.
                    </p>
                    <a href="#" class="btn btn-primary">Learn More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <h4 class="card-title">PHP Programming</h4>
                    <p class="card-text">
                        Learn PHP basics, forms, sessions,
                        cookies and CRUD operations.
                    </p>
                    <a href="#" class="btn btn-primary">Learn More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <h4 class="card-title">Computer Fundamentals</h4>
                    <p class="card-text">
                        Learn computer organization,
                        operating systems and networking basics.
                    </p>
                    <a href="#" class="btn btn-primary">Learn More</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
