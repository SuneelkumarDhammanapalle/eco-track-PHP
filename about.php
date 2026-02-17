<?php 
include 'db.php'; 
include 'layout.php'; 
showHeader("About Us"); 
?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-success">Our Mission</h1>
            <p class="lead text-muted">Building a sustainable future, one neighborhood at a time.</p>
        </div>

        <div class="row g-4 align-items-center mb-5">
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     class="img-fluid rounded shadow-sm" alt="Sustainability">
            </div>
            <div class="col-md-6">
                <h3>Why Eco-Track?</h3>
                <p>Did you know that the average power drill is used for only 13 minutes in its entire lifetime? At <strong>Eco-Track</strong>, we believe neighbors should share resources rather than everyone buying their own.</p>
                <p>Our platform helps reduce landfill waste and carbon footprints by encouraging the "Circular Economy"—borrowing instead of buying.</p>
            </div>
        </div>

        <div class="row text-center g-4 mb-5">
            <div class="col-md-4">
                <div class="p-4 border rounded bg-white shadow-sm h-100">
                    <div class="fs-1 mb-2">🤝</div>
                    <h5>Community</h5>
                    <p class="small text-muted">Connect with neighbors and build trust through sharing.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded bg-white shadow-sm h-100">
                    <div class="fs-1 mb-2">🌱</div>
                    <h5>Sustainability</h5>
                    <p class="small text-muted">Reduce consumption and help the planet by reusing items.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded bg-white shadow-sm h-100">
                    <div class="fs-1 mb-2">💰</div>
                    <h5>Save Money</h5>
                    <p class="small text-muted">Stop spending money on tools or items you only need once.</p>
                </div>
            </div>
        </div>

        <div class="bg-dark text-white p-5 rounded shadow">
            <h3 class="text-center mb-4">The Technology Behind Eco-Track</h3>
            <div class="row text-center">
                <div class="col-4"><strong>Backend:</strong> PHP 8.x</div>
                <div class="col-4"><strong>Database:</strong> MySQL</div>
                <div class="col-4"><strong>Frontend:</strong> Bootstrap 5</div>
            </div>
        </div>
    </div>
</div>

<?php showFooter(); ?>