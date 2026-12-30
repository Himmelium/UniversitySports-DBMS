<?php require_once 'includes/header.php'; ?>
<section class="card narrow">
    <h1>Student sign up</h1>
    <form action="insert_student.php" method="post" data-validate-signup>
        <label>Student login ID<input name="login_id" inputmode="numeric" autocomplete="off" minlength="5" maxlength="5" pattern="[0-9]{5}" title="Enter exactly five digits." data-validate="student-id" data-unique-check="user-login" required></label>
        <label>BRAC email<input type="email" name="email" autocomplete="email" data-validate="bracu-email" data-unique-check="user-email" required></label>
        <label>First name<input name="first_name" maxlength="80" autocomplete="given-name" required></label>
        <label>Last name<input name="last_name" maxlength="80" autocomplete="family-name" required></label>
        <label>Department<select name="department" required>
            <option value="">Choose your department</option>
            <option value="CSE">CSE</option>
            <option value="EEE">EEE</option>
            <option value="BBS">BBS</option>
            <option value="ARCH">ARCH</option>
        </select></label>
        <label>Batch year<input type="number" name="batch_year" min="2000" max="2100" required></label>
        <label>Date of birth (you must be at least 16)<input type="date" name="date_of_birth" data-validate="age-16" required></label>
        <label>Password (8+ characters)<input type="password" name="password" minlength="8" autocomplete="new-password" required></label>
        <button type="submit">Create student account</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
