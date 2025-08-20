*{box-sizing:border-box;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Open Sans','Helvetica Neue',sans-serif}
body{background:#f7f7fb;margin:0;color:#222}
a{color:#2563eb;text-decoration:none}
a:hover{text-decoration:underline}

.container{
  width:100%;
  max-width:900px;
  margin:40px auto;
  background:#fff;
  border-radius:16px;
  padding:28px;
  box-shadow:0 10px 30px rgba(0,0,0,.08)
}

h1,h2{margin:0 0 18px}
p{margin:6px 0}

form{display:grid;gap:12px}
input,select,button{
  padding:12px 14px;border:1px solid #e5e7eb;border-radius:10px;font-size:15px
}
button{
  background:#2563eb;color:#fff;border:none;font-weight:600;cursor:pointer
}
button:hover{filter:brightness(.95)}

.nav{display:flex;gap:12px;flex-wrap:wrap;margin-top:8px}
.nav a{
  display:inline-block;background:#eef2ff;border:1px solid #c7d2fe;
  padding:10px 14px;border-radius:10px
}

.table-container{overflow:auto}
table{width:100%;border-collapse:collapse;margin-top:10px}
th,td{border:1px solid #e5e7eb;padding:10px;text-align:left}
th{background:#f3f4f6}

.badge{display:inline-block;padding:4px 10px;border-radius:9999px;font-size:12px}
.badge.non{background:#eef2ff;color:#3730a3;border:1px solid #c7d2fe}
.badge.reguler{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
.badge.gold{background:#fff7ed;color:#b45309;border:1px solid #fed7aa}

.footer-hint{margin-top:10px;color:#6b7280;font-size:14px}

.notif{
  position:fixed; bottom:26px; left:50%; transform:translateX(-50%);
  background:#e0ffe0; color:#065f46; padding:14px 22px; border:2px solid #10b981;
  border-radius:12px; font-weight:600; text-align:center; z-index:9999;
  box-shadow:0 8px 24px rgba(0,0,0,.15); animation:fadeInOut 6s forwards
}
@keyframes fadeInOut{
  0%{opacity:0; transform:translate(-50%, 20px)}
  10%{opacity:1; transform:translate(-50%, 0)}
  80%{opacity:1}
  100%{opacity:0; transform:translate(-50%, 20px)}
}
