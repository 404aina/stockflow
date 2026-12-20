<?php

return [
    // Only a positive account ID enables public demo access.
    'user_id' => (int) env('STOCKFLOW_DEMO_USER_ID', 0),
];
