<?php
include 'config.php';

header('Content-Type: application/xml');

$sql = "SELECT * FROM museums";
$result = $conn->query($sql);

$xml = new SimpleXMLElement('<museums/>');

while($row = $result->fetch_assoc()) {
    $museum = $xml->addChild('museum');
    $museum->addChild('id', $row['id']);
    $museum->addChild('name', htmlspecialchars($row['name']));
    $museum->addChild('category', $row['category']);
    $museum->addChild('location', htmlspecialchars($row['location']));
    $museum->addChild('address', htmlspecialchars($row['address']));
    $museum->addChild('contact', htmlspecialchars($row['contact']));
    $museum->addChild('website', htmlspecialchars($row['website']));
    $museum->addChild('description', htmlspecialchars($row['description']));
}

echo $xml->asXML();
$conn->close();
?>
<?php
include 'config.php';

header('Content-Type: application/xml');

$sql = "SELECT * FROM museums";
$result = $conn->query($sql);

$xml = new SimpleXMLElement('<museums/>');

while($row = $result->fetch_assoc()) {
    $museum = $xml->addChild('museum');
    $museum->addChild('id', $row['id']);
    $museum->addChild('name', htmlspecialchars($row['name']));
    $museum->addChild('category', $row['category']);
    $museum->addChild('location', htmlspecialchars($row['location']));
    $museum->addChild('address', htmlspecialchars($row['address']));
    $museum->addChild('contact', htmlspecialchars($row['contact']));
    $museum->addChild('website', htmlspecialchars($row['website']));
    $museum->addChild('description', htmlspecialchars($row['description']));
}

echo $xml->asXML();
$conn->close();
?>
