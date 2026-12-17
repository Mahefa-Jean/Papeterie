<?php $columns = $columns ?? []; $rows = $rows ?? []; ?>

<table border="1" cellpadding="8" width="100%">

<thead>
    <tr>
        <?php foreach ($columns as $column){ ?>
            <th>
                <?= htmlspecialchars($column['label']) ?>
            </th>
        <?php } ?>
    </tr>
</thead>

<tbody id="data-list">

    <?php foreach ($rows as $row){ ?>

        <tr>
            <?php foreach ($columns as $column){ ?>

                <td>
                    <?= htmlspecialchars(
                        (string) ($row[$column['key']] ?? '')
                    ) ?>
                </td>

            <?php } ?>
        </tr>

    <?php }  ?>

</tbody>


</table>

<script>

    function addRow(values) {
    
        const tbody = document.getElementById('data-list');
    
        const tr = document.createElement('tr');
    
        values.forEach(value => {
    
            const td = document.createElement('td');
    
            td.textContent = value ?? '';
    
            tr.appendChild(td);
    
        });
    
        tbody.appendChild(tr);
    }
</script>