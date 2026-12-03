<?php
ob_start();

$isEdit  = !empty($acustomer);
$genders = ['Male', 'Female'];
$selectedGender = $acustomer['fld_customer_gender'] ?? '';
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="bi bi-people me-2"> Customers</h2>
        <p class="text-muted mb-0">Manage and track all your customers</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus text-primary me-2"></i>
                    Customer Form
                </h5>
                <small class="text-muted">Fill in the details of a customer</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>customercontroller/<?= $isEdit ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>

            <?php if ($isEdit): ?>
                <input type="hidden" name="original_customer_num" value="<?= htmlspecialchars($acustomer['fld_customer_num']) ?>">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-3">
                    <label for="customer_num" class="form-label">Customer ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_num" id="customer_num" type="text" class="form-control"
                        placeholder="Enter Customer ID" required
                        value="<?= htmlspecialchars($acustomer['fld_customer_num'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label for="customer_name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_name" id="customer_name" type="text" class="form-control"
                        placeholder="Enter Customer Name" required
                        value="<?= htmlspecialchars($acustomer['fld_customer_name'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label for="customer_gender" class="form-label">Gender <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="customer_gender" id="customer_gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <?php foreach ($genders as $g): ?>
                            <option value="<?= htmlspecialchars($g) ?>" <?= $selectedGender === $g ? 'selected' : '' ?>>
                                <?= htmlspecialchars($g) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="customer_phone" class="form-label">Phone <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_phone" id="customer_phone" type="text" class="form-control"
                        placeholder="Enter Phone Number" required
                        value="<?= htmlspecialchars($acustomer['fld_customer_phone'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label for="customer_register_date" class="form-label">Register Date <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_register_date" id="customer_register_date" type="date" class="form-control" required
                        value="<?= htmlspecialchars($acustomer['fld_customer_register_date'] ?? '') ?>">
                </div>
            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= $isEdit ? 'Update' : 'Create' ?>
                </button>
                <?php if ($isEdit): ?>
                    <a href="<?= BASE_URL ?>customercontroller" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </a>
                <?php else: ?>
                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Customer List
                </h5>
                <small class="text-muted">View and manage all customers</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($customers ?? []) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Register Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($customers)): ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['fld_customer_num']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_name']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_gender']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_phone']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_register_date']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>customercontroller/edit/<?= urlencode($customer['fld_customer_num']) ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-image"></i>
                                    </button>
                                    <a href="<?= BASE_URL ?>customercontroller/delete/<?= urlencode($customer['fld_customer_num']) ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this customer?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No customers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>