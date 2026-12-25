<?php

namespace Model;
class Rewards extends \Model {
    /** Pays a reward to its player once, and returns false when it was claimed before. */
    public static function claim($reward) {
        // The update changes a row for one request alone, even when the form is sent twice at once.
        $claimed = \DB::update('reward')->set(array('claimed' => \DB::expr('NOW()')))
          ->where('reward_id', $reward['reward_id'])->where('claimed', 'IS', NULL)->execute();
        if (!$claimed) return false;

        $hacker = \DB::select('experience', 'level', 'skill_points', 'money')->from('user')->where('user_id', $reward['user_id'])->execute()->as_array()[0];

        if ($reward['experience']) {
            $hacker['exp_next'] = \Hacker::experience($hacker['level'] + 1);
            $hacker['experience'] += $reward['experience'];
            while($hacker['experience'] >= $hacker['exp_next']) {
                $hacker['level'] += 1;
                $hacker['experience'] -= $hacker['exp_next'];
                $hacker['exp_next'] = \Hacker::experience($hacker['level'] + 1);
            }
            unset($hacker['exp_next']);
        }

        if ($reward['skill_points']) {
            $hacker['skill_points'] += $reward['skill_points'];
        }

        if ($reward['money']) {
            $hacker['money'] += $reward['money'];
        }

        if ($reward['achievements']) {
          foreach(json_decode($reward['achievements'], true) as $a)
            Achievements::award($a, $reward['user_id']);
        }

        if ($reward['train_id']) {
            $train = Train::process(\Hacker::get('train'));
            Train::add_experience($train[$reward['train_id']], $reward['train_experience']);
            $hacker['train'] = json_encode($train);
        }

        \Hacker::update($hacker, $reward['user_id']);
        return true;
    }


    public static function give($user_id, $reward, $title) {
      $reward['user_id'] = $user_id;
      $reward['title'] = $title;
      if (isset($reward['achievements'])) $reward['achievements'] = json_encode($reward['achievements']);
      \DB::insert('reward')->set($reward)->execute();
    }
}
