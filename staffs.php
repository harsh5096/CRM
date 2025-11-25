<?php include('user/includes1/header.php'); ?>

<!-- Add Leaflet CSS in head -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#4153B7; color:white; " class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Staff</h4>
            <a href="staffs-create.php" class="btn btn-light">Add Staff</a>
        </div>
        <div class="card-body">
            <?php alertMessage(); ?>
            <?php
            $staffs = getAll('staff');
            if (!$staffs) {
                echo '<h4 class="text-center mb-0">Something Went Wrong!</h4>';
                return false;
            }
            if (mysqli_num_rows($staffs) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead>
                            <tr>
                                <th class="text-center">ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody style="font-weight: normal; font-size: 0.875rem;"> <!-- Smaller font size added -->
                            <?php foreach ($staffs as $staffItem) : ?>
                                <tr>
                                    <td class="text-center"><?= $staffItem['id'] ?></td>
                                    <td><?= $staffItem['name'] ?></td>
                                    <td><?= $staffItem['email'] ?></td>
                                    <td class="text-center">
                                        <a href="staffs-edit.php?id=<?= $staffItem['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                                        <a href="staffs-delete.php?id=<?= $staffItem['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                        <button
                                            onclick="trackLocation('<?= $staffItem['phone']; ?>')"
                                            class="btn btn-primary btn-sm">
                                            Location
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Map Container -->
                <div id="map" style="height: 400px; margin-top: 30px;"></div>

            <?php
            } else {
            ?>
                <h4 class="text-center mb-0">No Record Found</h4>
            <?php
            }
            ?>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php') ?>

<!-- Leaflet JS (keep this in your footer) -->
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

<script>
    let map, marker;

    /**
     * Fetches the current location for the given phone number
     * and updates (or creates) the marker on the map.
     */
    function showLocation(phone) {
        fetch(`get_location.php?phone=${phone}`)
            .then(res => res.json())
            .then(data => {
                const {
                    latitude,
                    longitude
                } = data;
                if (!latitude || !longitude) {
                    console.warn("No location data available yet for", phone);
                    return;
                }

                // initialize map on first call
                if (!map) {
                    map = L.map('map').setView([latitude, longitude], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);
                    marker = L.marker([latitude, longitude]).addTo(map)
                        .bindPopup("Staff Location")
                        .openPopup();
                }
                // update marker & view on subsequent calls
                else {
                    marker.setLatLng([latitude, longitude]);
                    map.setView([latitude, longitude]);
                }
            })
            .catch(err => console.error("Error fetching location:", err));
    }

    /**
     * Starts a polling loop to refresh the staff location every `interval` ms.
     * Call this when the user clicks the "Location" button.
     */
    function trackLocation(phone, interval = 10000) {
        // render immediately
        showLocation(phone);
        // then every `interval` milliseconds
        return setInterval(() => showLocation(phone), interval);
    }
</script>