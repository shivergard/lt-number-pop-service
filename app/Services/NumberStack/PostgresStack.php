<?php

namespace App\Services\NumberStack;

use App\Interfaces\NumberStackInterface;
use Illuminate\Support\Facades\DB;
use Throwable;

class PostgresStack implements NumberStackInterface {

    public function push(int $number): void {
        DB::table('number_stack')->insert(
            [
                'value' => $number,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
    }

    public function pop(): ?int {
        return DB::transaction(
            function (){
                $row = DB::table('number_stack')
                         ->orderByDesc('id')
                         ->lockForUpdate()
                         ->first();

                if (!$row) {
                    return null;
                }

                DB::table('number_stack')->where(
                    'id',
                    $row->id
                )->delete();

                return $row->value;
            }
        );
    }

    public function isAvaliable(): bool {
        try {
            DB::select("SELECT 1");
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }

    public function name(): string {
        return "pg";
    }

}