<?php

return new class {
    private function isRepeatableWith($barcode, $rep)
    {
        if(strlen($rep) < 1) {
            return false;
        }
        $c = 0;
        while($c <= strlen($barcode)) {
            $check = substr($barcode, $c, strlen($rep));
            echo "$barcode: $check = $rep\n";
            if (!preg_match('/'.$check.'/', $rep)) {
                return false;
            }
            $c += strlen($rep);
        }
        return true;
    }

    public function part1(string $input): mixed
    {
        // TODO WIP
        $lines = array_map('trim', explode("\n",trim($input)));
        $res = 0;
        foreach($lines as $barcode) {
            $i = 0;
            $rep = '';
            while($i < strlen($barcode)) {
                if($barcode[$i] != '?') {
                    $rep.=$barcode[$i];
                } else {
                    //?
                }
                if($this->isRepeatableWith($barcode, $rep)) {
                    $res += strlen($rep);
                    break;
                }
                $i++;
            }
            break;
        }
        return $res;
    }

    public function part2(string $input): mixed
    {
        return null;
    }
};
