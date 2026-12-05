<?php

return new class {
    private function scan(int $period, string $expected): bool
    {
        $seen = [];

        for ($k = 0; $k < strlen($expected); $k++) {
            $char = $expected[$k];
            if ($char === '?') {
                continue;
            }

            $slot = $k % $period;
            if (!isset($seen[$slot])) {
                $seen[$slot] = $char;
            } elseif ($seen[$slot] !== $char) {
                return false;
            }
        }

        return true;
    }

    public function part1(string $input): mixed
    {
        $lines = array_map('trim', explode("\n", trim($input)));
        $res = 0;

        foreach ($lines as $barcode) {
            for ($i = 1; $i <= strlen($barcode); $i++) {
                if ($this->scan($i, $barcode)) {
                    $res += $i;
                    break;
                }
            }
        }

        return $res;
    }

    public function part2(string $input): mixed
    {
        return $this->part1(str_replace("\n", '', $input));
    }
};
