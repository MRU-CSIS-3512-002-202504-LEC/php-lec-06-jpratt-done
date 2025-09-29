<?php require path_to('views/partials/head.partial.php') ?>

<h1>Demos</h1>
<table>
    <thead>
        <tr>
            <th style="width: 80px;">Demo</th>
            <th>Topic</th>
            <th>Notes</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><a href="/demo-01">DEMO-01</a></td>
            <td>Dealing with NO results from queries.</td>
            <td>fetch()</td>
        </tr>
        <tr>
            <td><a href="/demo-02">DEMO-02</a></td>
            <td>Dealing with NO results from queries.</td>
            <td>fetchAll()</td>
        </tr>
        <tr>
            <td><a href="/demo-03">DEMO-03</a></td>
            <td>Dealing with NO results from queries.</td>
            <td>run()</td>
        </tr>
        <tr>
            <td><a href="/demo-04">DEMO-04</a></td>
            <td>CRUD: Create.</td>
            <td>INSERT-ing with DatabaseQueries.</td>
        </tr>
        <tr>
            <td><a href="/demo-05">DEMO-05</a></td>
            <td>CRUD: Update.</td>
            <td>UPDATE-ing with DatabaseQueries.</td>
        </tr>
        <tr>
            <td><a href="/demo-05a">DEMO-05a</a></td>
            <td>CRUD: Update.</td>
            <td>UPDATE-ing with DatabaseQueries. Hidden input field.</td>
        </tr>
        <tr>
            <td><a href="/demo-06">DEMO-06</a></td>
            <td>CRUD: Delete.</td>
            <td>DELETE-ing with DatabaseQueries.</td>
        </tr>
        <tr>
            <td><a href="/demo-07">DEMO-07</a></td>
            <td>Very basic form validation.</td>
            <td>Doesn't fill in previous values.</td>
        </tr>
        <tr>
            <td><a href="/demo-07a">DEMO-07a</a></td>
            <td>Very basic form validation.</td>
            <td>Fills in previous values with value attribute.</td>
        </tr>
    </tbody>
</table>

<?php require path_to('views/partials/foot.partial.php') ?>