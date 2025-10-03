<table id="customersList" class="table table-striped">
    <thead>
        <tr>
             <th class="text-left">ID</th>
            <th class="text-left">Name</th>
            <th class="text-left">Email</th>
            <th class="text-left">End-user Number</th>
            <th class="text-left">Added By</th>
            <th class="text-left">Added date</th>
            <th class="text-left">Status</th>
            <th class="text-left">Enable</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($customers) && is_array($customers)) {?>
            <?php foreach ($customers as $cus) { ?>
                <tr>
                     <td class="text-left"><?php echo $cus['id']; ?></td>
                    <td class="text-left"><?php echo $cus['first_name'] . ' ' . $cus['name']; ?></td>
                    <td class="text-left"><?php echo $cus['email']; ?></td>
                    <td class="text-left"><?php echo $cus['number']; ?></td>
                    <td class="text-left"><?php echo $cus['added_by']; ?></td>
                    <td class="text-left"><?php echo date('jS F, Y', strtotime($cus['added'])); ?></td>
                    <td class="text-left">
                        <?php if($cus['status'] == '0') { ?>
                            <p class="mdc-typography mdc-theme--dark"> Disabled</p>
                        <?php } else { ?>
                            <p class="mdc-typography mdc-theme--primary"> Active</p>
                        <?php } ?>
                    </td>
                    <td class="text-left">
                        <?php if($cus['status'] == '0') { ?>
                            <a href="javascript:void(0);" class="action enableCustomer" title="Enable Customer Account" data-id="<?php echo $cus['id']; ?>"><i class="mdi mdi-account-check"></i></a>
                        <?php } else { ?>
                            <a href="javascript:void(0);" class="action disabled" title="Enable Customer Account" data-id="0"><i class="mdi mdi-account-check"></i></a>
                        <?php } ?>
                    </td>
                    <td class="text-center">
                        <a href="javascript:void(0);" class="action editCustomer" title="Edit End-user Data" data-id="<?php echo $cus['id']; ?>"><i class="mdi mdi-pencil-box"></i></a>
                        <a href="javascript:void(0);" class="action deleteCustomer" title="Delete Customer Account" data-claims="<?php echo $cus['claims']; ?>" data-id="<?php echo $cus['id']; ?>"><i class="mdi mdi-account-remove"></i></a>
                        <a href="<?php echo base_url().'admin/claims/'. base64_encode($cus['id']); ?>" class="action customerClaims" title="Check Customer Claims" data-id="<?php echo $cus['id']; ?>"><i class="mdi mdi-file-document"></i></a>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>
    </tbody>
</table>