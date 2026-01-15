<?php
include "config.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: manage_members.php");
    exit;
}

// Optional: If you want to prevent deletion of members who have issued books, check issue_records first.
// Example:
// $check = $conn->prepare("SELECT COUNT(*) as cnt FROM issue_records WHERE member_id = ? AND status='Issued'");
// $check->bind_param("i", $id); $check->execute(); $res = $check->get_result()->fetch_assoc();
// if ($res['cnt'] > 0) { header("Location: manage_members.php?msg=" . urlencode("Cannot delete: member has issued books.")); exit; }

$del = $conn->prepare("DELETE FROM members WHERE id = ?");
$del->bind_param("i", $id);
if ($del->execute()) {
    $del->close();
    header("Location: manage_members.php?msg=" . urlencode("Member deleted successfully."));
    exit;
} else {
    $del->close();
    header("Location: manage_members.php?msg=" . urlencode("Error deleting member."));
    exit;
}
