<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h2>Change Password</h2>
        <form id="changePasswordForm" novalidate>
            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" class="form-control" placeholder="Enter current password" name="currentPassword">
            </div>
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" class="form-control" placeholder="Enter new password" name="newPassword">
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" class="form-control" placeholder="Confirm new password" name="confirmPassword">
            </div>
            <button class="btn btn-success">Update Password</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function() {
            $.validator.addMethod(
                "regex",
                function(value, element, regexp) {
                    let re = new RegExp(regexp);
                    return this.optional(element) || re.test(value);
                },
                "Invalid format"
            );

            $("#changePasswordForm").validate({
                rules: {
                    currentPassword: {
                        required: true,
                        minlength: 8,
                        maxlength: 20,
                    },
                    newPassword: {
                        required: true,
                        minlength: 8,
                        maxlength: 20,
                        regex: "^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[@$!%*#?&])[A-Za-z\\d@$!%*#?&]{8,20}$",
                    },
                    confirmPassword: {
                        required: true,
                        equalTo: "#newPassword",
                    },
                },
                messages: {
                    currentPassword: {
                        required: "Current password is required",
                        minlength: "Password must be at least 8 characters",
                        maxlength: "Password must be less than 20 characters",
                    },
                    newPassword: {
                        required: "New password is required",
                        minlength: "Password must be at least 8 characters",
                        maxlength: "Password must be less than 20 characters",
                        regex: "Password must contain an uppercase letter, a lowercase letter, a number, and a special character",
                    },
                    confirmPassword: {
                        required: "Confirm password is required",
                        equalTo: "Passwords do not match",
                    },
                },
                errorElement: "div",
                errorPlacement: function(error, element) {
                    error.addClass("invalid-feedback");
                    element.after(error);
                },
                highlight: function(element) {
                    $(element).addClass("is-invalid").removeClass("is-valid");
                },
                unhighlight: function(element) {
                    $(element).addClass("is-valid").removeClass("is-invalid");
                },
            });
        });
    </script>
</body>

</html>