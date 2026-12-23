<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Credenciales de Acceso · PrimeMovil</title>
</head>
<body style="margin:0;padding:24px;background:#F5F7FA;font-family:Inter,Arial,sans-serif;color:#1E293B;">
    <div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E6E9F0;border-radius:12px;overflow:hidden;">
        <div style="background:#1B2032;color:#FFFFFF;padding:24px;">
            <div style="font-size:18px;font-weight:700;">PrimeMovil · Holded Invoicing</div>
            <div style="font-size:12px;color:#CBD5E1;margin-top:4px;">Alta de nuevo usuario</div>
        </div>
        <div style="padding:24px;font-size:14px;line-height:1.6;">
            <p>Hola <strong>{{ $user->name }}</strong>,</p>
            <p>Se ha creado tu cuenta de acceso en el sistema de facturación:</p>

            <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:16px;margin:16px 0;font-size:13px;">
                <div><strong>Tienda:</strong> {{ $user->company?->name ?? 'Todas las tiendas' }}</div>
                <div><strong>Rol:</strong> {{ $user->roleLabel() }}</div>
                <div><strong>Email:</strong> {{ $user->email }}</div>
                <div><strong>Contraseña temporal:</strong> <code style="background:#FFFFFF;padding:2px 6px;border:1px solid #CBD5E1;border-radius:4px;font-weight:700;">{{ $plainPassword }}</code></div>
            </div>

            <p>Puedes iniciar sesión en: <a href="{{ route('login') }}" style="color:#FF3B5C;font-weight:600;">{{ route('login') }}</a></p>
            <p style="font-size:12px;color:#64748B;">Por seguridad, te recomendamos cambiar tu contraseña desde <strong>Mi Perfil</strong> tras iniciar sesión.</p>
        </div>
    </div>
</body>
</html>
