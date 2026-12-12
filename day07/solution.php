<?php

class Location {
    public function __construct(public int $x, public int $y)
    {
    }
}

return new class {
    public function part1(string $input): mixed
    {
        $lines = array_map('trim', explode("\n", trim($input)));

        $locations = [];

        $todo = [...$lines, 'end'];
        $lastTodoCount = count($todo);
        while (1) {
            $line = array_shift($todo);
            $done = false;

            if ($line === 'end') {
                if ($lastTodoCount == count($todo)) {
                    break;
                }
                $lastTodoCount = count($todo);
            }

            preg_match_all('/([A-Z]+) is at ([\d]+),([\d]+)/', $line, $matches);
            if ($matches[0]) {
                $l = $matches[1][0];
                $x = intval($matches[2][0]);
                $y = intval($matches[3][0]);
                $locations[$l] = new Location($x, $y);
                $done = true;

            }
            preg_match_all('/([A-Z]+) is \+?([-]?[\d]+),\+?([-]?[\d]+) from ([A-Z]+)/', $line, $matches);
            if ($matches[0]) {
                $from = $matches[4][0];
                if (isset($locations[$from])) {
                    $l = $matches[1][0];
                    $x = intval($matches[2][0]);
                    $y = intval($matches[3][0]);
                    $locations[$l] = new Location($locations[$from]->x + $x, $locations[$from]->y + $y);
                    $done = true;
                }
            }
            preg_match_all('/([A-Z]+) is between ([A-Z]+) and ([A-Z]+)/', $line, $matches);
            if ($matches[0]) {
                $b1 = $matches[2][0];
                $b2 = $matches[3][0];
                if(isset($locations[$b1]) && isset($locations[$b2])) {
                    $l = $matches[1][0];
                    $x = intdiv($locations[$b1]->x + $locations[$b2]->x, 2);
                    $y = intdiv($locations[$b1]->y + $locations[$b2]->y, 2);
                    $locations[$l] = new Location($x, $y);
                    $done = true;
                }
            }

            if (!$done) {
                $todo[] = $line;
            }
        }

        return $locations['SHOVEL']->x.','.$locations['SHOVEL']->y;
    }

    public function part2(string $input): mixed
    {
        return null;
    }
};
