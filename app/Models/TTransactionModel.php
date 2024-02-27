<?php

namespace App\Models;

use CodeIgniter\Model;

class TTransactionModel extends Model
{
    protected $table      = 't_transaction';
    protected $primaryKey = 'ttr_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['ttr_no_rekening', 'ttr_user_id', 'ttr_tujuan', 'ttr_nama_pelanggan', 'ttr_harga_pokok', 'ttr_biaya_admin', 'ttr_jumlah', 'ttr_no_reff', 'ttr_tgl_eksekusi', 'ttr_tgl_transaksi', 'ttr_status', 'ttr_useride', 'ttr_update_dte'];


    public function user_entry()
    {
        $transaction = $this->db->table('t_transaction')
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->select('ttr_update_dte, tu_nama')
            ->where('ttr_id', 1)
            ->get()
            ->getRowArray();


        return $transaction;
    }

    public function user_entry_date($start_date, $end_date)
    {
        $transaction = $this->db->table('t_transaction')
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->select('ttr_update_dte, tu_nama')
            ->where("ttr_tgl_eksekusi BETWEEN '$start_date' AND '$end_date'")
            ->get()
            ->getRowArray();


        return $transaction;
    }

    public function check_date($start_date, $end_date)
    {

        $transaction = $this->db->table('t_transaction')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi')
            ->orderBy('t_transaction.ttr_user_id, t_transaction.ttr_tgl_eksekusi', 'ASC')
            ->where("ttr_tgl_eksekusi BETWEEN '$start_date' AND '$end_date'")
            ->get()
            ->getResultArray();

        return $transaction;
    }

    public function max_off_us()
    {
        $p_fraud_mb = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'MAX_OFF_US')
            ->join('p_common_fraud', 'p_common_fraud.pf_id = p_fraud_mb.pf_id')
            ->get()
            ->getResultArray();


        $likeConditions = [];

        foreach ($p_fraud_mb as $row) {
            $pcf_descrip = $row['pcf_descrip'];
            $pcf_value = $row['pcf_value'];

            $likeConditions[] = "($pcf_descrip LIKE '%$pcf_value%')";
        }

        $likeCondition = implode(' OR ', $likeConditions);

        $result = [];
        $transaction = $this->db->table('t_transaction')
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi, ttr_no_rekening, ttr_tujuan, ttr_nama_pelanggan, ttr_harga_pokok, 
        ttr_biaya_admin, ttr_jumlah,ttr_no_reff, ttr_status, ttr_tgl_transaksi, ttr_update_dte, tu_nama')
            ->where('ttr_harga_pokok >=', $row['pf_parameter'])
            ->where("($likeCondition)")
            ->orderBy('ttr_tgl_eksekusi', 'DESC')
            ->orderBy('ttr_user_id', 'ASC')
            ->get()
            ->getResultArray();

        $result = [
            'pf_parameter' => $p_fraud_mb[0]['pf_parameter'],
            'transaction' => $transaction,
        ];
        return $result;
    }

    public function max_off_us_date($start_date, $end_date)
    {
        $p_fraud_mb = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'MAX_OFF_US')
            ->join('p_common_fraud', 'p_common_fraud.pf_id = p_fraud_mb.pf_id')
            ->get()
            ->getResultArray();


        $likeConditions = [];

        foreach ($p_fraud_mb as $row) {
            $pcf_descrip = $row['pcf_descrip'];
            $pcf_value = $row['pcf_value'];

            $likeConditions[] = "($pcf_descrip LIKE '%$pcf_value%')";
        }

        $likeCondition = implode(' OR ', $likeConditions);

        $result = [];
        $transaction = $this->transaction_fds($row['pf_parameter'], $likeCondition, $start_date, $end_date);

        $result = [
            'pf_parameter' => $p_fraud_mb[0]['pf_parameter'],
            'transaction' => $transaction,
        ];
        return $result;
    }

    public function max_on_us()
    {
        $p_fraud_mb = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'MAX_ON_US')
            ->join('p_common_fraud', 'p_common_fraud.pf_id = p_fraud_mb.pf_id')
            ->get()
            ->getResultArray();

        $likeConditions = [];

        foreach ($p_fraud_mb as $row) {
            $pcf_descrip = $row['pcf_descrip'];
            $pcf_value = $row['pcf_value'];

            $likeConditions[] = "($pcf_descrip LIKE '%$pcf_value%')";
        }

        $likeCondition = implode(' OR ', $likeConditions);

        $result = [];

        $transaction = $this->db->table('t_transaction')
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi, ttr_no_rekening, ttr_tujuan, ttr_nama_pelanggan, ttr_harga_pokok, 
        ttr_biaya_admin, ttr_jumlah,ttr_no_reff, ttr_status, ttr_tgl_transaksi, ttr_update_dte, tu_nama')
            ->where('ttr_harga_pokok >=', $row['pf_parameter'])
            ->where("($likeCondition)")
            ->orderBy('ttr_tgl_eksekusi', 'DESC')
            ->orderBy('ttr_user_id', 'ASC')
            ->get()
            ->getResultArray();

        $result = [
            'pf_parameter' => $p_fraud_mb[0]['pf_parameter'],
            'transaction' => $transaction,
        ];
        return $result;
    }

    public function max_on_us_date($start_date, $end_date)
    {
        $p_fraud_mb = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'MAX_ON_US')
            ->join('p_common_fraud', 'p_common_fraud.pf_id = p_fraud_mb.pf_id')
            ->get()
            ->getResultArray();

        $likeConditions = [];

        foreach ($p_fraud_mb as $row) {
            $pcf_descrip = $row['pcf_descrip'];
            $pcf_value = $row['pcf_value'];

            $likeConditions[] = "($pcf_descrip LIKE '%$pcf_value%')";
        }

        $likeCondition = implode(' OR ', $likeConditions);

        $result = [];

        $transaction = $this->transaction_fds($row['pf_parameter'], $likeCondition, $start_date, $end_date);

        $result = [
            'pf_parameter' => $p_fraud_mb[0]['pf_parameter'],
            'transaction' => $transaction,
        ];
        return $result;
    }

    public function max_purchase()
    {
        $p_fraud_mb = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'MAX_PURCHASE')
            ->join('p_common_fraud', 'p_common_fraud.pf_id = p_fraud_mb.pf_id')
            ->get()
            ->getResultArray();

        $likeConditions = [];

        foreach ($p_fraud_mb as $row) {
            $pcf_descrip = $row['pcf_descrip'];
            $pcf_value = $row['pcf_value'];

            $likeConditions[] = "($pcf_descrip LIKE '%$pcf_value%')";
        }

        $likeCondition = implode(' OR ', $likeConditions);

        $result = [];

        $transaction = $this->db->table('t_transaction')
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi, ttr_no_rekening, ttr_tujuan, ttr_nama_pelanggan, ttr_harga_pokok, 
        ttr_biaya_admin, ttr_jumlah,ttr_no_reff, ttr_status, ttr_tgl_transaksi, ttr_update_dte, tu_nama')
            ->where('ttr_harga_pokok >=', $row['pf_parameter'])
            ->where("($likeCondition)")
            ->orderBy('ttr_tgl_eksekusi', 'DESC')
            ->orderBy('ttr_user_id', 'ASC')
            ->get()
            ->getResultArray();

        $result = [
            'pf_parameter' => $p_fraud_mb[0]['pf_parameter'],
            'transaction' => $transaction,
        ];
        return $result;
    }
    public function max_purchase_date($start_date, $end_date)
    {
        $p_fraud_mb = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'MAX_PURCHASE')
            ->join('p_common_fraud', 'p_common_fraud.pf_id = p_fraud_mb.pf_id')
            ->get()
            ->getResultArray();

        $likeConditions = [];

        foreach ($p_fraud_mb as $row) {
            $pcf_descrip = $row['pcf_descrip'];
            $pcf_value = $row['pcf_value'];

            $likeConditions[] = "($pcf_descrip LIKE '%$pcf_value%')";
        }

        $likeCondition = implode(' OR ', $likeConditions);

        $result = [];

        $transaction = $this->transaction_fds($row['pf_parameter'], $likeCondition, $start_date, $end_date);


        $result = [
            'pf_parameter' => $p_fraud_mb[0]['pf_parameter'],
            'transaction' => $transaction,
        ];
        return $result;
    }

    public function max_payment()
    {
        $p_fraud_mb = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'MAX_PAYMENT')
            ->join('p_common_fraud', 'p_common_fraud.pf_id = p_fraud_mb.pf_id')
            ->get()
            ->getResultArray();

        $likeConditions = [];

        foreach ($p_fraud_mb as $row) {
            $pcf_descrip = $row['pcf_descrip'];
            $pcf_value = $row['pcf_value'];

            $likeConditions[] = "($pcf_descrip LIKE '%$pcf_value%')";
        }

        $likeCondition = implode(' OR ', $likeConditions);

        $result = [];

        $transaction = $this->db->table('t_transaction')
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi, ttr_no_rekening, ttr_tujuan, ttr_nama_pelanggan, ttr_harga_pokok, 
        ttr_biaya_admin, ttr_jumlah,ttr_no_reff, ttr_status, ttr_tgl_transaksi, ttr_update_dte, tu_nama')
            ->where('ttr_harga_pokok >=', $row['pf_parameter'])
            ->where("($likeCondition)")
            ->orderBy('ttr_tgl_eksekusi', 'DESC')
            ->orderBy('ttr_user_id', 'ASC')
            ->get()
            ->getResultArray();

        $result = [
            'pf_parameter' => $p_fraud_mb[0]['pf_parameter'],
            'transaction' => $transaction,
        ];
        return $result;
    }

    public function max_payment_date($start_date, $end_date)
    {
        $p_fraud_mb = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'MAX_PAYMENT')
            ->join('p_common_fraud', 'p_common_fraud.pf_id = p_fraud_mb.pf_id')
            ->get()
            ->getResultArray();

        $likeConditions = [];

        foreach ($p_fraud_mb as $row) {
            $pcf_descrip = $row['pcf_descrip'];
            $pcf_value = $row['pcf_value'];

            $likeConditions[] = "($pcf_descrip LIKE '%$pcf_value%')";
        }

        $likeCondition = implode(' OR ', $likeConditions);

        $result = [];

        $transaction = $this->transaction_fds($row['pf_parameter'], $likeCondition, $start_date, $end_date);

        $result = [
            'pf_parameter' => $p_fraud_mb[0]['pf_parameter'],
            'transaction' => $transaction,
        ];
        return $result;
    }

    public function max_transaction()
    {
        $pf_frequency_transaction = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'FREQUENCY_TRANSACTION')
            ->select('pf_fieldcd, pf_parameter')
            ->get()
            ->getRowArray();

        $pf_frequency_time = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'FREQUENCY_TRANSACTION_TIME')
            ->select('pf_fieldcd, pf_parameter')
            ->get()
            ->getRowArray();

        $frequency_transaction = $pf_frequency_transaction['pf_parameter'];
        $frequency_transaction_time = $pf_frequency_time['pf_parameter'];

        $results = $this->select('t_transaction.ttr_user_id, t_transaction.ttr_tgl_eksekusi, COUNT(*) as transaction_count')
            ->join('t_transaction AS t2', 't2.ttr_user_id = t_transaction.ttr_user_id AND TIMESTAMPDIFF(SECOND, t_transaction.ttr_tgl_eksekusi, t2.ttr_tgl_eksekusi) BETWEEN 0 AND ' . $this->db->escape($frequency_transaction_time))
            ->groupBy(['t_transaction.ttr_user_id', 't_transaction.ttr_tgl_eksekusi'])
            ->having('transaction_count >=', $frequency_transaction)
            ->findAll();

        return $results;
    }

    public function transaction_ordered()
    {

        $transaction = $this->db->table('t_transaction')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi')
            ->orderBy('t_transaction.ttr_user_id, t_transaction.ttr_tgl_eksekusi', 'ASC')
            ->get()
            ->getResultArray();

        return $transaction;
    }

    public function transaction_user($user)
    {

        $transaction = $this->db->table('t_transaction')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi, ttr_no_rekening, ttr_tujuan, ttr_nama_pelanggan, ttr_harga_pokok, 
            ttr_biaya_admin, ttr_jumlah,ttr_no_reff, ttr_status, ttr_tgl_transaksi, ttr_update_dte, tu_nama')
            ->where('ttr_user_id', $user)
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->get()
            ->getResultArray();

        return $transaction;
    }




    public function detect_anomalies()
    {
        $pf_frequency_transaction = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'FREQUENCY_TRANSACTION')
            ->select('pf_fieldcd, pf_parameter')
            ->get()
            ->getRowArray();

        $pf_frequency_time = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'FREQUENCY_TRANSACTION_TIME')
            ->select('pf_fieldcd, pf_parameter')
            ->get()
            ->getRowArray();

        $frequency_transaction = $pf_frequency_transaction['pf_parameter'];
        $frequency_transaction_time = $pf_frequency_time['pf_parameter'];
        $anomaliesv2 = [];
        $users = $this->distinct()->select('ttr_user_id')->get()->getResultArray();

        foreach ($users as $user) {
            $userId = $user['ttr_user_id'];
            $transactions = $this->transaction_user($userId);
            // Sort transactions by execution time
            usort($transactions, function ($a, $b) {
                return strtotime($a['ttr_tgl_eksekusi']) - strtotime($b['ttr_tgl_eksekusi']);
            });

            $current_anomaly = [];
            $transaction_count = 0;
            $previous_timestamp = null;
            $first_transaction_timestamp = null;

            foreach ($transactions as $transaction) {
                $timestamp = strtotime($transaction['ttr_tgl_eksekusi']);

                if ($first_transaction_timestamp === null) {
                    $first_transaction_timestamp = $timestamp;
                }

                if ($previous_timestamp === null) {
                    $current_anomaly[] = $transaction;
                    $transaction_count = 1;
                } elseif ($timestamp - $previous_timestamp <= $frequency_transaction_time) {
                    $current_anomaly[] = $transaction;
                    $transaction_count++;
                } else {
                    if ($transaction_count >= $frequency_transaction) {
                        if ($first_transaction_timestamp - strtotime($current_anomaly[0]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                            $anomaliesv2[] = $current_anomaly;
                        }
                    }

                    $current_anomaly = [$transaction];
                    $transaction_count = 1;
                    $first_transaction_timestamp = $timestamp;
                }

                $previous_timestamp = $timestamp;
            }

            if ($transaction_count >= $frequency_transaction) {
                if ($first_transaction_timestamp - strtotime($current_anomaly[0]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                    $anomaliesv2[] = $current_anomaly;
                }
            }
        }

        // Remove non-eligible transactions before eligible transactions
        $final_anomalies = [];
        foreach ($anomaliesv2 as $anomaly) {
            $is_valid = false;
            $first_valid_index = 0;
            for ($i = 0; $i < count($anomaly); $i++) {
                if (strtotime($anomaly[count($anomaly) - 1]['ttr_tgl_eksekusi']) - strtotime($anomaly[$i]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                    $is_valid = true;
                    $first_valid_index = $i;
                    break;
                }
            }

            if ($is_valid) {
                $final_anomalies[] = array_slice($anomaly, $first_valid_index);
            }
        }

        return [
            'anomalies' => $final_anomalies,
            'frequency_transaction' => $frequency_transaction,
            'frequency_transaction_time' => $frequency_transaction_time
        ];
    }

    public function detect_anomaliesv2()
    {
        $pf_frequency_transaction = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'FREQUENCY_TRANSACTION')
            ->select('pf_fieldcd, pf_parameter')
            ->get()
            ->getRowArray();

        $pf_frequency_time = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'FREQUENCY_TRANSACTION_TIME')
            ->select('pf_fieldcd, pf_parameter')
            ->get()
            ->getRowArray();

        $frequency_transaction = $pf_frequency_transaction['pf_parameter'];
        $frequency_transaction_time = $pf_frequency_time['pf_parameter'];
        $anomaliesv2 = [];
        $users = $this->distinct()->select('ttr_user_id')->get()->getResultArray();

        foreach ($users as $user) {
            $userId = $user['ttr_user_id'];
            $transactions = $this->transaction_user($userId);
            // Sort transactions by execution time
            usort($transactions, function ($a, $b) {
                return strtotime($a['ttr_tgl_eksekusi']) - strtotime($b['ttr_tgl_eksekusi']);
            });

            $current_anomaly = [];
            $transaction_count = 0;
            $previous_timestamp = null;
            $first_transaction_timestamp = null;

            foreach ($transactions as $transaction) {
                $timestamp = strtotime($transaction['ttr_tgl_eksekusi']);

                if ($first_transaction_timestamp === null) {
                    $first_transaction_timestamp = $timestamp;
                }

                if ($previous_timestamp === null) {
                    $current_anomaly[] = $transaction;
                    $transaction_count = 1;
                } elseif ($timestamp - $previous_timestamp <= $frequency_transaction_time) {
                    $current_anomaly[] = $transaction;
                    $transaction_count++;
                } else {
                    if ($transaction_count >= $frequency_transaction) {
                        if ($first_transaction_timestamp - strtotime($current_anomaly[0]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                            $anomaliesv2[] = $current_anomaly;
                        }
                    }

                    $current_anomaly = [$transaction];
                    $transaction_count = 1;
                    $first_transaction_timestamp = $timestamp;
                }

                $previous_timestamp = $timestamp;
            }

            if ($transaction_count >= $frequency_transaction) {
                if ($first_transaction_timestamp - strtotime($current_anomaly[0]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                    $anomaliesv2[] = $current_anomaly;
                }
            }
        }

        // Remove non-eligible transactions before eligible transactions
        $final_anomalies = [];
        foreach ($anomaliesv2 as $anomaly) {
            if (count($anomaly) >= $frequency_transaction) {
                $is_valid = false;
                $first_valid_index = 0;
                for ($i = 0; $i < count($anomaly); $i++) {
                    if (strtotime($anomaly[count($anomaly) - 1]['ttr_tgl_eksekusi']) - strtotime($anomaly[$i]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                        $is_valid = true;
                        $first_valid_index = $i;
                        break;
                    }
                }

                if ($is_valid) {
                    $final_anomalies[] = array_slice($anomaly, $first_valid_index);
                }
            }
        }

        // Remove anomaly group with length of data less than frequency_transaction
        $final_anomalies = array_filter($final_anomalies, function ($anomaly) use ($frequency_transaction) {
            return count($anomaly) >= $frequency_transaction;
        });

        return [
            'anomalies' => $final_anomalies,
            'frequency_transaction' => $frequency_transaction,
            'frequency_transaction_time' => $frequency_transaction_time
        ];
    }

    public function detect_anomalies_date($start_date, $end_date)
    {
        $pf_frequency_transaction = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'FREQUENCY_TRANSACTION')
            ->select('pf_fieldcd, pf_parameter')
            ->get()
            ->getRowArray();

        $pf_frequency_time = $this->db->table('p_fraud_mb')
            ->where('pf_fieldcd', 'FREQUENCY_TRANSACTION_TIME')
            ->select('pf_fieldcd, pf_parameter')
            ->get()
            ->getRowArray();

        $frequency_transaction = $pf_frequency_transaction['pf_parameter'];
        $frequency_transaction_time = $pf_frequency_time['pf_parameter'];
        $anomaliesv2 = [];
        $users = $this->distinct()->select('ttr_user_id')->get()->getResultArray();

        foreach ($users as $user) {
            $userId = $user['ttr_user_id'];
            $transactions = $this->transaction_user_date($userId, $start_date, $end_date);
            // Sort transactions by execution time
            usort($transactions, function ($a, $b) {
                return strtotime($a['ttr_tgl_eksekusi']) - strtotime($b['ttr_tgl_eksekusi']);
            });

            $current_anomaly = [];
            $transaction_count = 0;
            $previous_timestamp = null;
            $first_transaction_timestamp = null;

            foreach ($transactions as $transaction) {
                $timestamp = strtotime($transaction['ttr_tgl_eksekusi']);

                if ($first_transaction_timestamp === null) {
                    $first_transaction_timestamp = $timestamp;
                }

                if ($previous_timestamp === null) {
                    $current_anomaly[] = $transaction;
                    $transaction_count = 1;
                } elseif ($timestamp - $previous_timestamp <= $frequency_transaction_time) {
                    $current_anomaly[] = $transaction;
                    $transaction_count++;
                } else {
                    if ($transaction_count >= $frequency_transaction) {
                        if ($first_transaction_timestamp - strtotime($current_anomaly[0]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                            $anomaliesv2[] = $current_anomaly;
                        }
                    }

                    $current_anomaly = [$transaction];
                    $transaction_count = 1;
                    $first_transaction_timestamp = $timestamp;
                }

                $previous_timestamp = $timestamp;
            }

            if ($transaction_count >= $frequency_transaction) {
                if ($first_transaction_timestamp - strtotime($current_anomaly[0]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                    $anomaliesv2[] = $current_anomaly;
                }
            }
        }

        // Remove non-eligible transactions before eligible transactions
        $final_anomalies = [];
        foreach ($anomaliesv2 as $anomaly) {
            if (count($anomaly) >= $frequency_transaction) {
                $is_valid = false;
                $first_valid_index = 0;
                for ($i = 0; $i < count($anomaly); $i++) {
                    if (strtotime($anomaly[count($anomaly) - 1]['ttr_tgl_eksekusi']) - strtotime($anomaly[$i]['ttr_tgl_eksekusi']) <= $frequency_transaction_time) {
                        $is_valid = true;
                        $first_valid_index = $i;
                        break;
                    }
                }

                if ($is_valid) {
                    $final_anomalies[] = array_slice($anomaly, $first_valid_index);
                }
            }
        }

        // Remove anomaly group with length of data less than frequency_transaction
        $final_anomalies = array_filter($final_anomalies, function ($anomaly) use ($frequency_transaction) {
            return count($anomaly) >= $frequency_transaction;
        });

        return [
            'anomalies' => $final_anomalies,
            'frequency_transaction' => $frequency_transaction,
            'frequency_transaction_time' => $frequency_transaction_time
        ];
    }


    private function sortTransactionsByTime($transactions)
    {
        usort($transactions, function ($a, $b) {
            return strtotime($a['ttr_tgl_eksekusi']) - strtotime($b['ttr_tgl_eksekusi']);
        });

        return $transactions;
    }

    private function transaction_fds($parameter, $condition, $start_date, $end_date)
    {
        return $this->db->table('t_transaction')
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi, ttr_no_rekening, ttr_tujuan, ttr_nama_pelanggan, ttr_harga_pokok, 
        ttr_biaya_admin, ttr_jumlah,ttr_no_reff, ttr_status, ttr_tgl_transaksi, ttr_update_dte, tu_nama')
            ->where('ttr_status', 'Success')
            ->where("($condition)")
            ->where("ttr_tgl_eksekusi BETWEEN '$start_date' AND '$end_date'")
            ->selectSum('ttr_harga_pokok', 'total_harga_pokok')
            ->groupBy('ttr_no_rekening')
            ->having('total_harga_pokok >=', $parameter) // Use having instead of where
            ->orderBy('ttr_tgl_eksekusi', 'DESC')
            ->orderBy('ttr_user_id', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function transaction_user_date($user, $start_date, $end_date)
    {

        $transaction = $this->db->table('t_transaction')
            ->select('ttr_id, ttr_user_id, ttr_tgl_eksekusi, ttr_no_rekening, ttr_tujuan, ttr_nama_pelanggan, ttr_harga_pokok, 
            ttr_biaya_admin, ttr_jumlah,ttr_no_reff, ttr_status, ttr_tgl_transaksi, ttr_update_dte, tu_nama')
            ->where('ttr_user_id', $user)
            ->where("ttr_tgl_eksekusi BETWEEN '$start_date' AND '$end_date'")
            ->join('t_users', 't_users.tu_employee_id = t_transaction.ttr_useride', 'left')
            ->get()
            ->getResultArray();

        return $transaction;
    }
}
