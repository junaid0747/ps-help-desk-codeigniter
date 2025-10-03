<table id="claimsList" class="table table-striped">
    <thead>
        <tr>
        
            <th class="text-left">Reference Number</th>
            <th class="text-left">Incident Number</th>
            <th class="text-left">Incident By</th>
            <th class="text-left">End-user Number</th>
            <th class="text-left">Date Received</th>
            <th class="text-left">Status</th>
            <th class="text-left">Date Closed</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($claims) && is_array($claims)) {?>
            <?php foreach ($claims as $clm) { ?>
                <tr>
                    <td class="text-left"><?php echo $clm['id']; ?></td>
                    <td class="text-left"><?php echo $clm['incident_number']; ?></td>
                    <td class="text-left"><?php echo  $clm['first_name'] . ' ' . $clm['name']; ?></td>
                    <td class="text-left"><?php echo $clm['number']; ?></td>
                    <td class="text-left"><?php echo $clm['added']; ?></td>
                    <td class="text-left">
                        <p class="mdc-typography mdc-theme--primary"><?= ucfirst(str_replace("_", " ", $clm['status'])); ?></p>
                    </td>
                    <td class="text-left"><?php echo $clm['closing']; ?></td>
                    <td class="text-center">
                        <a href="<?php echo base_url().'admin/claims/details/'.base64_encode($clm['id']); ?>" class="action viewClaim" title="View Claim Details" data-id="<?php echo $clm['id']; ?>"><i class="mdi mdi-eye"></i></a>
                        <a href="javascript:void(0);" class="action deleteClaim" title="Delete Claim" data-id="<?php echo $clm['id']; ?>"><i class="mdi mdi-delete"></i></a>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>
    </tbody>
</table>