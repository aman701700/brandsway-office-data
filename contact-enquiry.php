<?php
require_once(__DIR__ . "/common/header.php");
?>
<style>
    tr th {
        background: rgba(8, 155, 171, 1) !important;
        color: #fff !important;
    }

    tr td {
        font-size: 12px;
    }

    .card-title {
        font-size: 1.2rem;
    }

    div.dt-buttons>.dt-button:first-child,
    div.dt-buttons>div.dt-button-split .dt-button:first-child {
        margin-left: 0;
        background: #49d344;
        color: white;
        margin: 10px;
        border: none;
    }

    button.dt-button.buttons-csv.buttons-html5 {
        background: #ef605e;
        color: white;
        margin: 10px;
        border: none;
    }

    button.dt-button.buttons-pdf.buttons-html5 {
        background: #0b313b;
        color: white;
        margin: 10px;
        border: none;
    }

    .dt-buttons {
        padding: 10px;
    }

    input[type="search"] {
        border: 1px solid #089bab !important;
        margin: 17px;
    }

    div#contact-table_info {
        color: #089bab;
        padding: 20px;
    }

    div#contact-table_paginate {
        padding: 20px;
        color: #ffffff;
    }

    a.paginate_button.current {
        background: #089bab !important;
    }

    a#contact-table_previous {
        border: 1px solid #089bab;
        background: #089bab;
        color: white !important;
    }

    a#contact-table_next {
        border: 1px solid #089bab;
        background: #089bab;
        color: white !important;
    }

</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between" style="background: rgba(8, 155, 171, 1);">
                    <div class="iq-header-title">
                        <h4 class="card-title text-white">Contact Enquiry</h4>
                    </div>
                </div>
                <div class="iq-card-header" style="background: rgba(8, 155, 171, 1);border-radius:unset;">
                    <div class="iq-header-title d-flex pt-2 gap-2">
                        <select class="form-select custom-select-class w-25" style="margin-left:10px;" id="action_selector">
                            <option value="">Select Option</option>
                            <option value="delete">Delete</option>
                        </select>
                        <button onclick="deleteContactQueries();" id="delete_btn" class="btn btn-danger custom-btn-class">Delete</button>
                    </div>
                </div>

                <div class="iq-card-body p-0">

                    <?php if (isset($_SESSION['error'])): ?>

                        <?php unset($_SESSION['error']);
                        ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?= $_SESSION['success'] ?>
                        </div>
                        <?php unset($_SESSION['success']);
                        ?>
                    <?php endif; ?>

                    <div class="row">
                        <?php
                        $query = "SELECT * FROM form_data WHERE status = 0 ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        ?>

                        <div class="col-12">
                            <table id="contact-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th cope="col"><input class="check-all" type="checkbox"></th>
                                        <th>#ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Service</th>
                                        <th>Page</th>
                                        <th>Date Time</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result) > 0):
                                        $loop = 0;
                                    ?>
                                        <?php while ($row = mysqli_fetch_assoc($result)):
                                            $loop++;
                                        ?>
                                            <tr>
                                                <td><input data-ref="<?= $row['id'] ?>" class="check-box" type="checkbox"></td>
                                                <td><?= $loop ?></td>
                                                <td><?= htmlspecialchars($row['name']) ?></td>
                                                <td><?= htmlspecialchars($row['email']) ?></td>
                                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                                <td><?= htmlspecialchars($row['service']) ?></td>
                                                <td><?= htmlspecialchars($row['page_url'] ?? "") ?></td>
                                                <td><?= date("d M Y, h:i A", strtotime($row['date_time'])) ?></td>
                                                <td>
                                                    <!-- View Button -->
                                                    <a href="view-message.php?ref=<?= encryption($row['id']) ?>" title="View" class="btn btn-sm btn-success mb-2" style="padding: 2px 6px;">
                                                        <i class="ri-eye-line" style="font-size: 12px;"></i>
                                                    </a>
                                                    <!-- Delete Button -->
                                                    <a href="delete-message.php?id=<?= encryption($row['id']) ?>" title="Delete" class="btn btn-sm btn-danger mb-2" style="padding: 2px 6px;" onclick="return confirm('Are you sure you want to delete this?');">
                                                        <i class="ri-delete-bin-line" style="font-size: 12px;"></i>
                                                    </a>
                                                </td>

                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>

                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once(__DIR__ . "/common/footer.php");
        ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            let checkboxAll = document.querySelector(".check-all");
            let checkboxes = document.querySelectorAll(".check-box");

            checkboxAll.addEventListener("change", () => {
                if (checkboxAll.checked) {
                    console.log("Checked");
                    checkboxes.forEach((checkbox) => {
                        checkbox.checked = true;
                    });
                } else {
                    console.log("Unchecked");
                    checkboxes.forEach((checkbox) => {
                        checkbox.checked = false;
                    });
                }
            });

            async function deleteContactQueries() {

                let action = document.getElementById('action_selector')?.value;
                if (action.trim() != "delete") {
                    return;
                }
                let refId = [];
                const checkboxes = document.querySelectorAll('input[type="checkbox"]');

                checkboxes.forEach((checkbox) => {
                    if (checkbox.checked) {
                        refId.push(checkbox.getAttribute('data-ref'));
                    }
                });

                refId = refId.filter(value => value != null);
                if (refId.length === 0) {
                    await Swal.fire({
                        title: "Warning!",
                        text: "Please select at least one entry for deletion.",
                        icon: "warning",
                        confirmButtonText: "OK",
                    });
                    return;
                }

                console.log(refId);
                console.log(refId.length);

                const confirmResult = await Swal.fire({
                    title: `${refId.length} entries queued for deletion`,
                    text: "Are you sure you want to proceed with deleting the selected entries?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete them",
                });

                if (confirmResult.isConfirmed) {
                    try {
                        const response = await fetch('delete-contact-queries.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                refId
                            }),
                        });

                        const result = await response.json();

                        if (response.ok && result.success) {
                            await Swal.fire({
                                title: "Deleted!",
                                text: `${refId.length} entries were successfully deleted.`,
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            location.reload();
                        } else {
                            await Swal.fire({
                                title: "Failed!",
                                text: "Some or all entries could not be deleted. Please try again.",
                                icon: "error",
                                confirmButtonText: "Retry",
                            });
                        }
                    } catch (error) {
                        await Swal.fire({
                            title: "Error!",
                            text: `An error occurred: ${error.message}`,
                            icon: "error",
                            confirmButtonText: "Close",
                        });
                    }
                }
            }
        </script>
        <script>
            $(document).ready(function() {
                $('#contact-table').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'pdf'
                    ],
                    pageLength: 10,
                    lengthMenu: [5, 10, 25, 50, 100]
                });
            });
        </script>