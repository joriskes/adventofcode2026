<?php

class Id
{
    public function __construct(public $count, public $num)
    {

    }
}

return new class {
    public function part1(string $input): mixed
    {
        $numbers = array_map('intval', array_map('trim', explode("\n", $input)));
        $counts = [];
        foreach($numbers as $n) {
            if(!isset($counts[$n])) {
                $counts[$n] = new Id(0, $n);
            }
            $counts[$n]->count++;
        }
        usort($counts, function (Id $a, Id $b) {
            return $a->count < $b->count;
        });
        $res = 1;
        for($i=0; $i<3; $i++) {
            $res *= $counts[$i]->num;
        }

        return $res;
    }

    public function part2(string $input): mixed
    {
        return null;
    }
};
