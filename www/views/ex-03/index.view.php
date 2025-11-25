<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Log Incident</title>
    <link rel="stylesheet" href="/styles/ex-03/styles.css" />
</head>

<body>
    <main class="container">
        <form action="" method="post" class="incident-form">
            <h1>Log New Incident</h1>

            <!-- Hidden field for the ticket ID. A unique value would typically be generated server-side. -->
            <input
                type="hidden"
                id="ticket_id"
                name="ticket_id"
                value="<?= $new_incident_id ?>" />

            <div class="form-group">
                <label for="incident_description">Incident Description</label>
                <textarea
                    id="incident_description"
                    name="incident_description"
                    rows="5"
                    required></textarea>
            </div>

            <fieldset class="form-group">
                <legend>Incident Severity</legend>
                <div class="radio-group">
                    <label>
                        <input
                            type="radio"
                            name="incident_severity"
                            value="low"
                            checked />
                        Low</label>
                    <label>
                        <input type="radio" name="incident_severity" value="medium" />
                        Medium</label>
                    <label>
                        <input type="radio" name="incident_severity" value="critical" />
                        Critical</label>
                </div>
            </fieldset>

            <button type="submit" class="submit-btn">Log Incident</button>
        </form>

        <section class="display-area">
            <h2>Recent Incidents</h2>
            <table>
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Severity</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($incidents as $incident): ?>
                        <tr class="severity-<?= $incident['severity'] ?>">
                            <td><?= $incident['incident_id'] ?></td>
                            <td><?= $incident['severity'] ?></td>
                            <td class="truncated-description">
                                <?= $incident['desc'] ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </section>
    </main>
</body>

</html>