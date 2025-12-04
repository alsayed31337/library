<?php

class MoneroWallet
{
    public function __construct() {

    }

    public function get_balance(int $account_index, array $address_indices = [], bool $all_accounts = false, bool $strict = false): array {

        return ['balance' => 0, 'unlocked_balance' => 0, 'multisig_import_needed' => false, 
            'time_to_unlock' => false, 'blocks_to_unlock' => false, 'per_subaddress' => 
            [['account_index' => 0, 'address_index' => 0, 'address' => '', 'balance' => 0, 
            'unlocked_balance' => 0, 'label' => '', 'num_unspent_outputs' => 0, 'time_to_unlock' => 0, 
            'blocks_to_unlock' => 0]]];
    }


}

class Monerod
{
    public function __construct() {

    }

}
