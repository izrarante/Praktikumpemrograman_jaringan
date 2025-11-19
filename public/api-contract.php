<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
    }
    h1 {
        text-align: center;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #888;
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #f2f2f2ff;
    }
</style>

<h1>API Contract</h1>

<table border="1">
    <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Autentikasi</th>
        <th>Params/Body</th>
        <th>Respon</th>
    </tr>
    <tr>
        <td>/api/v1/auth/login</td>
        <td>POST</td>
        <td>-</td>
        <td>email, password</td>
        <td>{ success: true, token: "..." }</td>
    </tr>
    <tr>
        <td>/api/v1/health</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{ status: "ok" }</td>
    </tr>
    <tr>
        <td>/api/v1/version</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{ version: "1.0.0", name: "API PHP Native" }</td>
    </tr>
    <tr>
        <td>/api/v1/users</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>page, per_page</td>
        <td>{ meta: {...}, data: [...] }</td>
    </tr>
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>id</td>
        <td>{ id: 1, name: "...", email: "..." }</td>
    </tr>
    <tr>
        <td>/api/v1/upload</td>
        <td>POST</td>
        <td>Bearer</td>
        <td>file</td>
        <td>{ success: true, filename: "..." }</td>
    </tr>
</table>