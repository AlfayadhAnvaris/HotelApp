<div>
  <!-- Breadcrumb -->
  <div class="page-breadcrumb mb-4">
    <div class="row">
      <div class="col-6 align-self-center">
        <h4 class="page-title fw-bold text-primary">🏨 Dashboard</h4>
        <p class="text-muted small mt-1">
          Explore and manage hotel bookings with style
        </p>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container px-4">
    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-md-4">
        <div
          class="card shadow-sm border-0 rounded-4 overflow-hidden card-hover h-100"
        >
          <div class="position-relative">
            <img
              src="https://images.unsplash.com/photo-1576678927484-cc907957088c?w=800"
              class="card-img-top rounded-top-4"
              alt="Hotel Image"
            />
            <span
              class="badge bg-primary position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill shadow"
              >⭐ 4.8</span
            >
          </div>
          <div class="card-body">
            <h5 class="card-title fw-semibold text-dark mb-2">
              Grand Palace Hotel
            </h5>
            <p class="card-text text-muted mb-3">
              Located in the city center, luxury suites and rooftop dining.
            </p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="text-primary fw-bold fs-6">$250 / night</span>
              <button
                class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm"
              >
                <i class="bi bi-calendar-check me-2"></i>Book Now
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Add more cards here -->
    </div>
  </div>

  <!-- Styles -->
  <style>
    .card-hover {
      transition: all 0.3s ease;
    }

    .card-hover:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
    }

    .card img {
      transition: transform 0.4s ease;
    }

    .card:hover img {
      transform: scale(1.05);
    }

    .page-title {
      font-size: 1.75rem;
      letter-spacing: -0.5px;
    }
  </style>

  <!-- Bootstrap Icons -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
  />
</div>
