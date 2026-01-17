<!-- Booking & Revenue Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-bed fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Today's Bookings</p>
                    <h6 class="mb-0">15</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-users fa-3x text-success"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Guests</p>
                    <h6 class="mb-0">120</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-dollar-sign fa-3x text-warning"></i>
                <div class="ms-3">
                    <p class="mb-2">Today's Revenue</p>
                    <h6 class="mb-0">$1,200</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-chart-line fa-3x text-danger"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Revenue</p>
                    <h6 class="mb-0">$25,000</h6>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Booking & Revenue End -->

<!-- Booking Chart Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light text-center rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Bookings Over Time</h6>
                    <a href="#">Show All</a>
                </div>
                <canvas id="bookings-chart"></canvas>
            </div>
        </div>
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light text-center rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Revenue Over Time</h6>
                    <a href="#">Show All</a>
                </div>
                <canvas id="revenue-chart"></canvas>
            </div>
        </div>
    </div>
</div>
<!-- Booking Chart End -->

<!-- Recent Bookings Start -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Recent Bookings</h6>
            <a href="#">Show All</a>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-dark">
                        <th scope="col">Date</th>
                        <th scope="col">Booking ID</th>
                        <th scope="col">Guest Name</th>
                        <th scope="col">Room</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>15 Sep 2025</td>
                        <td>BK-1023</td>
                        <td>Ali Khan</td>
                        <td>Deluxe</td>
                        <td>$120</td>
                        <td>Confirmed</td>
                        <td><a class="btn btn-sm btn-primary" href="#">Detail</a></td>
                    </tr>
                    <tr>
                        <td>15 Sep 2025</td>
                        <td>BK-1024</td>
                        <td>Fatima Ali</td>
                        <td>Suite</td>
                        <td>$220</td>
                        <td>Pending</td>
                        <td><a class="btn btn-sm btn-primary" href="#">Detail</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Recent Bookings End -->
