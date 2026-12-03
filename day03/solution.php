<?php

return new class {
    public function part1(string $input): mixed
    {
        $rows = array_map('trim', explode("\n",$input));
        $l = strlen($rows[0]);
        $count = 0;
        for($y=0;$y<count($rows);$y++) {
            for($x=0;$x<$l;$x++) {
                if($rows[$y][$x] == '#') {
                    for($i=$x+1;$i<$l;$i++) {
                        if($rows[$y][$i] == '#') {
                            $space = $i-$x;
                            if($y+$space < count($rows)) {
                                if($rows[$y+$space][$x] == '#' && $rows[$y+$space][$i] == '#') {
                                    $count++;
                                }
                            }
                        }
                    }
                }
            }
        }

        return $count;
    }

    public function part2(string $input): mixed
    {
        return null;
    }
};
