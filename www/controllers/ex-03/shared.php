<?php

function next_ticket()
{
    return "INC-" . mt_rand(10000, 99999);
}
