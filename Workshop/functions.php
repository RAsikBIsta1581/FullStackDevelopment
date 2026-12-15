<?php

// Formats a number as "6 weeks" or "1 week".
function formatDuration($weeks) {
  return (int) $weeks === 1 ? "1 week" : (int) $weeks . " weeks";
}

// The resource types a user may choose (used for the dropdown and for validation).
function allowedResourceTypes() {
  return ['PDF', 'Video', 'Tutorial', 'Guide', 'Documentation', 'Practice'];
}