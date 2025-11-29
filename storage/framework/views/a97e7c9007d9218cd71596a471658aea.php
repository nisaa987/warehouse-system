<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            background: url('<?php echo e(asset('images/background.jpeg')); ?>') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(6px);
            z-index: 1;
        }

        .login-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 45px 35px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            color: #1f2937;
        }

        .login-card h3 {
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
            color: #111827;
        }

        .form-label {
            color: #374151;
            font-weight: 500;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 16px;
            border: 1.5px solid #d1d5db;
            background: #fff;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59,130,246,0.25);
        }

        .btn-login {
            border-radius: 12px;
            padding: 12px;
            font-size: 17px;
            font-weight: 600;
            background: linear-gradient(to right, #3b82f6, #2563eb);
            border: none;
            color: white;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: linear-gradient(to right, #2563eb, #1e40af);
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            opacity: 0.95;
            transition: all 0.4s ease;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }
    </style>
</head>
<body>
    <div class="overlay"></div>

    <div class="login-card">
        <h3>Login</h3>

        
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        
        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                <?php echo e($errors->first()); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

<form method="POST" action="<?php echo e(route('login.proses')); ?>" novalidate>
    <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="Masukkan email"
                    required
                    oninvalid="this.setCustomValidity('Email wajib diisi!')"
                    oninput="this.setCustomValidity('')"
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Masukkan password" 
                    required
                    oninvalid="this.setCustomValidity('Password wajib diisi!')"
                    oninput="this.setCustomValidity('')"
                >
            </div>

            <button type="submit" class="btn btn-login w-100">Login</button>
        </form>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const alert = document.querySelector('.alert');
            if (alert) {
                setTimeout(() => {
                    const fade = new bootstrap.Alert(alert);
                    fade.close();
                }, 10000); // 3 detik
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/login.blade.php ENDPATH**/ ?>