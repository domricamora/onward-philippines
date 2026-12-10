<?php
declare(strict_types=1);

function bindStatementParams(mysqli_stmt $statement, string $types, array $params): void
{
    if ($types === '') {
        return;
    }

    $bindArguments = [$types];

    foreach ($params as $index => $value) {
        $params[$index] = $value;
        $bindArguments[] = &$params[$index];
    }

    call_user_func_array([$statement, 'bind_param'], $bindArguments);
}

final class EmployeeRepository
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function findNameById(int $employeeId): string
    {
        $statement = $this->db->prepare('SELECT fullName FROM employeetbl WHERE employeeId = ? LIMIT 1');

        if (!$statement) {
            return '';
        }

        $statement->bind_param('i', $employeeId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return $row['fullName'] ?? '';
    }

    public function findById(int $employeeId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM employeetbl WHERE employeeId = ? LIMIT 1');

        if (!$statement) {
            return null;
        }

        $statement->bind_param('i', $employeeId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return $row ?: null;
    }

    public function clientCount(int $employeeId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) AS total FROM membershipdata WHERE referringId = ?');

        if (!$statement) {
            return 0;
        }

        $statement->bind_param('i', $employeeId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return (int) ($row['total'] ?? 0);
    }

    public function updateEmployee(int $employeeId, array $payload): bool
    {
        $statement = $this->db->prepare(
            'UPDATE employeetbl
             SET fullName = ?, phoneNumber = ?, address = ?, userLevel = ?, position = ?, currentId = ?, username = ?, dateRegistered = ?
             WHERE employeeId = ?'
        );

        if (!$statement) {
            return false;
        }

        $statement->bind_param(
            'ssssssssi',
            $payload['fullName'],
            $payload['phoneNumber'],
            $payload['address'],
            $payload['userLevel'],
            $payload['position'],
            $payload['currentId'],
            $payload['username'],
            $payload['dateRegistered'],
            $employeeId
        );
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    public function createEmployee(array $payload): ?int
    {
        $statement = $this->db->prepare(
            'INSERT INTO employeetbl (fullName, phoneNumber, userLevel, position, currentId, username, password, dateRegistered)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        if (!$statement) {
            return null;
        }

        $statement->bind_param(
            'ssssssss',
            $payload['fullName'],
            $payload['phoneNumber'],
            $payload['userLevel'],
            $payload['position'],
            $payload['currentId'],
            $payload['username'],
            $payload['password'],
            $payload['dateRegistered']
        );
        $statement->execute();
        $insertId = $statement->affected_rows > 0 ? $this->db->insert_id : null;
        $statement->close();

        return $insertId ? (int) $insertId : null;
    }

    public function deleteEmployee(int $employeeId): bool
    {
        $statement = $this->db->prepare('DELETE FROM employeetbl WHERE employeeId = ?');

        if (!$statement) {
            return false;
        }

        $statement->bind_param('i', $employeeId);
        $statement->execute();
        $success = $statement->affected_rows > 0;
        $statement->close();

        return $success;
    }

    public function updateEmployeeUpload(int $employeeId, string $fileName): bool
    {
        $statement = $this->db->prepare('UPDATE employeetbl SET upload = ? WHERE employeeId = ?');

        if (!$statement) {
            return false;
        }

        $statement->bind_param('si', $fileName, $employeeId);
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    public function listCoordinatorsWithMonthlyReceivables(string $month, string $year): array
    {
        $statement = $this->db->prepare(
            "SELECT
                e.employeeId,
                e.fullName,
                COALESCE(SUM(CASE
                    WHEN p.status = 'paid' AND p.dueDate LIKE CONCAT(?, '/%', ?)
                    THEN p.amount
                    ELSE 0
                END), 0) AS paymentReceived
             FROM employeetbl e
             LEFT JOIN paymenttbl p ON p.employeeId = e.employeeId
             WHERE e.userLevel = 4
             GROUP BY e.employeeId, e.fullName
             ORDER BY e.fullName ASC"
        );

        if (!$statement) {
            return [];
        }

        $statement->bind_param('ss', $month, $year);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $rows;
    }

    public function listCoordinatorsWithCurrentCollectibles(): array
    {
        $thresholdDate = date('m/d/Y', strtotime('-1 month'));
        $statement = $this->db->prepare(
            "SELECT
                e.employeeId,
                e.fullName,
                COALESCE(NULLIF(e.phoneNumber, ''), '') AS phoneNumber,
                COALESCE(SUM(CASE
                    WHEN p.status = 'unpaid'
                     AND STR_TO_DATE(p.dueDate, '%m/%d/%Y') <= STR_TO_DATE(?, '%m/%d/%Y')
                    THEN p.amount
                    ELSE 0
                END), 0) AS collectibleAmount,
                COUNT(CASE
                    WHEN p.status = 'unpaid'
                     AND STR_TO_DATE(p.dueDate, '%m/%d/%Y') <= STR_TO_DATE(?, '%m/%d/%Y')
                    THEN 1
                    ELSE NULL
                END) AS collectibleCount
             FROM employeetbl e
             LEFT JOIN paymenttbl p ON p.employeeId = e.employeeId
             WHERE e.userLevel = 4
             GROUP BY e.employeeId, e.fullName, e.phoneNumber
             ORDER BY collectibleAmount DESC, e.fullName ASC"
        );

        if (!$statement) {
            return [];
        }

        $statement->bind_param('ss', $thresholdDate, $thresholdDate);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $rows;
    }

    public function listEmployees(?string $search = null, ?int $userLevel = null, bool $excludeCoordinators = false): array
    {
        $query = [
            'SELECT employeeId, fullName, phoneNumber, address, userLevel, position, currentId',
            'FROM employeetbl',
            'WHERE 1 = 1',
        ];

        $types = '';
        $params = [];

        if ($userLevel !== null) {
            $query[] = 'AND userLevel = ?';
            $types .= 'i';
            $params[] = $userLevel;
        }

        if ($excludeCoordinators) {
            $query[] = 'AND userLevel != 4';
        }

        if ($search !== null && $search !== '') {
            $query[] = 'AND fullName LIKE ?';
            $types .= 's';
            $params[] = '%' . $search . '%';
        }

        $query[] = 'ORDER BY fullName ASC, employeeId ASC';

        $statement = $this->db->prepare(implode(' ', $query));

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $params);

        $statement->execute();
        $result = $statement->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $rows;
    }
}

final class MemberRepository
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function memberStats(?int $employeeId = null): array
    {
        return [
            'total' => $this->countDistinctMembers($employeeId),
            'paidToday' => $this->countDistinctMembers($employeeId, 'paid'),
            'unpaidToday' => $this->countDistinctMembers($employeeId, 'unpaid'),
        ];
    }

    public function listMembers(?int $employeeId = null, ?string $action = null, string $search = ''): array
    {
        $query = [
            'SELECT DISTINCT',
            '    m.memberId,',
            '    m.lastName,',
            '    m.firstName,',
            "    CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,",
            '    COALESCE(NULLIF(m.note, \'\'), \'\') AS note,',
            '    COALESCE(NULLIF(m.status, \'\'), \'\') AS status,',
            '    md.membershipId',
            'FROM membertbl m',
            'LEFT JOIN membershipdata md ON md.memberId = m.memberId',
            'WHERE 1 = 1',
        ];

        $types = '';
        $params = [];

        if ($employeeId !== null) {
            $query[] = 'AND EXISTS (SELECT 1 FROM membershipdata md WHERE md.memberId = m.memberId AND md.referringId = ?)';
            $types .= 'i';
            $params[] = $employeeId;

            if ($action === 'paid') {
                $query[] = "AND EXISTS (SELECT 1 FROM paymenttbl p WHERE p.memberId = m.memberId AND p.status = 'paid' AND p.paymentDate = ?)";
                $types .= 's';
                $params[] = date('m/d/Y');
            } elseif ($action === 'unpaid') {
                $query[] = "AND EXISTS (SELECT 1 FROM paymenttbl p WHERE p.memberId = m.memberId AND p.status = 'unpaid' AND p.dueDate = ?)";
                $types .= 's';
                $params[] = date('m/d/Y');
            }
        }

        if ($search !== '') {
            $query[] = 'AND CONCAT_WS(\' \', m.firstName, m.middleName, m.lastName) LIKE ?';
            $types .= 's';
            $params[] = '%' . $search . '%';
        }

        $query[] = 'ORDER BY m.lastName ASC, m.firstName ASC, m.memberId DESC';

        $statement = $this->db->prepare(implode(' ', $query));

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $params);

        $statement->execute();
        $result = $statement->get_result();
        $members = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $members;
    }

    public function hasMembership(int $memberId): bool
    {
        $statement = $this->db->prepare(
            'SELECT membershipId FROM membershipdata WHERE memberId = ? LIMIT 1'
        );

        if (!$statement) {
            return false;
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return !empty($row['membershipId']);
    }

    public function listDirectoryMembers(?string $status = null, string $search = ''): array
    {
        $query = [
            'SELECT',
            '    m.memberId,',
            "    CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,",
            '    COALESCE(NULLIF(m.cellPhone1, \'\'), \'\') AS cellPhone1,',
            '    COALESCE(m.age, \'\') AS age,',
            '    COALESCE(NULLIF(m.sex, \'\'), \'\') AS sex,',
            '    COALESCE(NULLIF(m.note, \'\'), \'\') AS note,',
            '    COALESCE(NULLIF(m.status, \'\'), \'\') AS status,',
            '    md.membershipId',
            'FROM membertbl m',
            'LEFT JOIN membershipdata md ON md.memberId = m.memberId',
            'WHERE 1 = 1',
        ];

        $types = '';
        $params = [];

        if ($status !== null && $status !== '') {
            $query[] = 'AND LOWER(m.status) = ?';
            $types .= 's';
            $params[] = strtolower($status);
        }

        if ($search !== '') {
            $query[] = 'AND CONCAT_WS(\' \', m.firstName, m.middleName, m.lastName) LIKE ?';
            $types .= 's';
            $params[] = '%' . $search . '%';
        }

        $query[] = 'ORDER BY m.lastName ASC, m.firstName ASC, m.memberId DESC';

        $statement = $this->db->prepare(implode(' ', $query));

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $params);

        $statement->execute();
        $result = $statement->get_result();
        $members = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $members;
    }

    public function listCurrentMembers(string $search = ''): array
    {
        $today = date('m/d/Y');
        $todayEscaped = $this->db->real_escape_string($today);
        $searchSql = '';

        if ($search !== '') {
            $searchEscaped = $this->db->real_escape_string('%' . $search . '%');
            $searchSql = " AND CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) LIKE '{$searchEscaped}'";
        }

        $sql = "
            SELECT
                m.memberId,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                COALESCE(NULLIF(m.cellPhone1, ''), '') AS cellPhone1,
                COALESCE(m.age, '') AS age,
                COALESCE(NULLIF(m.sex, ''), '') AS sex,
                COALESCE(NULLIF(m.note, ''), '') AS note,
                COALESCE(NULLIF(m.status, ''), '') AS status,
                MAX(md.membershipId) AS membershipId
            FROM membertbl m
            INNER JOIN membershipdata md ON md.memberId = m.memberId
            INNER JOIN (
                SELECT DISTINCT memberId
                FROM paymenttbl
            ) paid_members ON paid_members.memberId = m.memberId
            LEFT JOIN (
                SELECT DISTINCT memberId
                FROM paymenttbl
                WHERE status = 'unpaid'
                  AND STR_TO_DATE(dueDate, '%m/%d/%Y') < STR_TO_DATE('{$todayEscaped}', '%m/%d/%Y')
            ) overdue_members ON overdue_members.memberId = m.memberId
            WHERE LOWER(COALESCE(NULLIF(m.status, ''), '')) != 'used'
              AND overdue_members.memberId IS NULL
              {$searchSql}
            GROUP BY m.memberId, m.firstName, m.middleName, m.lastName, m.cellPhone1, m.age, m.sex, m.note, m.status
            ORDER BY m.lastName ASC, m.firstName ASC, m.memberId DESC
        ";

        $result = $this->db->query($sql);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countCurrentMembers(): int
    {
        $today = date('m/d/Y');
        $todayEscaped = $this->db->real_escape_string($today);
        $result = $this->db->query(
            "SELECT COUNT(DISTINCT m.memberId) AS total
             FROM membertbl m
             INNER JOIN membershipdata md ON md.memberId = m.memberId
             INNER JOIN (
                 SELECT DISTINCT memberId
                 FROM paymenttbl
             ) paid_members ON paid_members.memberId = m.memberId
             LEFT JOIN (
                 SELECT DISTINCT memberId
                 FROM paymenttbl
                 WHERE status = 'unpaid'
                   AND STR_TO_DATE(dueDate, '%m/%d/%Y') < STR_TO_DATE('{$todayEscaped}', '%m/%d/%Y')
             ) overdue_members ON overdue_members.memberId = m.memberId
             WHERE LOWER(COALESCE(NULLIF(m.status, ''), '')) != 'used'
               AND overdue_members.memberId IS NULL"
        );

        if (!$result) {
            return 0;
        }

        $row = $result ? $result->fetch_assoc() : null;

        return (int) ($row['total'] ?? 0);
    }

    public function findById(int $memberId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM membertbl WHERE memberId = ? LIMIT 1');

        if (!$statement) {
            return null;
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        if (!$row) {
            return null;
        }

        $row['memberName'] = trim(implode(' ', array_filter([
            $row['firstName'] ?? '',
            $row['middleName'] ?? '',
            $row['lastName'] ?? '',
            $row['suffix'] ?? '',
        ])));

        return $row;
    }

    public function statusCounts(): array
    {
        $counts = [
            'all' => 0,
            'active' => 0,
            'used' => 0,
            'restructured' => 0,
            'forfeited' => 0,
        ];

        $result = $this->db->query(
            "SELECT LOWER(COALESCE(NULLIF(status, ''), '')) AS statusKey, COUNT(*) AS total
             FROM membertbl
             GROUP BY LOWER(COALESCE(NULLIF(status, ''), ''))"
        );

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $statusKey = (string) ($row['statusKey'] ?? '');
                $counts['all'] += (int) ($row['total'] ?? 0);

                if (array_key_exists($statusKey, $counts)) {
                    $counts[$statusKey] = (int) ($row['total'] ?? 0);
                }
            }
        }

        return $counts;
    }

    public function findReferrerId(int $memberId): ?int
    {
        $statement = $this->db->prepare('SELECT referringId FROM membershipdata WHERE memberId = ? LIMIT 1');

        if (!$statement) {
            return null;
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return isset($row['referringId']) ? (int) $row['referringId'] : null;
    }

    public function memberExistsByName(string $firstName, string $middleName, string $lastName): bool
    {
        $statement = $this->db->prepare(
            'SELECT memberId FROM membertbl WHERE firstName = ? AND middleName = ? AND lastName = ? LIMIT 1'
        );

        if (!$statement) {
            return false;
        }

        $statement->bind_param('sss', $firstName, $middleName, $lastName);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return !empty($row['memberId']);
    }

    public function createMember(array $payload): ?int
    {
        $statement = $this->db->prepare(
            'INSERT INTO membertbl (
                firstName, middleName, lastName, suffix, birthDate, birthPlace, age, sex, civilStatus,
                nationality, facebook, cellPhone1, cellPhone2, address, occupation, employer, workAddress, workId, status
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        if (!$statement) {
            return null;
        }

        $statement->bind_param(
            'sssssssssssssssssss',
            $payload['firstName'],
            $payload['middleName'],
            $payload['lastName'],
            $payload['suffix'],
            $payload['birthDate'],
            $payload['birthPlace'],
            $payload['age'],
            $payload['sex'],
            $payload['civilStatus'],
            $payload['nationality'],
            $payload['facebook'],
            $payload['cellPhone1'],
            $payload['cellPhone2'],
            $payload['address'],
            $payload['occupation'],
            $payload['employer'],
            $payload['workAddress'],
            $payload['workId'],
            $payload['status']
        );
        $statement->execute();
        $insertId = $statement->affected_rows > 0 ? $this->db->insert_id : null;
        $statement->close();

        return $insertId ? (int) $insertId : null;
    }

    public function updateMember(int $memberId, array $payload): bool
    {
        $statement = $this->db->prepare(
            'UPDATE membertbl SET
                firstName = ?, middleName = ?, lastName = ?, suffix = ?, birthDate = ?, birthPlace = ?, age = ?, sex = ?,
                civilStatus = ?, nationality = ?, facebook = ?, cellPhone1 = ?, cellPhone2 = ?, address = ?, occupation = ?,
                employer = ?, workAddress = ?, workId = ?, note = ?, status = ?
             WHERE memberId = ?'
        );

        if (!$statement) {
            return false;
        }

        $statement->bind_param(
            'ssssssssssssssssssssi',
            $payload['firstName'],
            $payload['middleName'],
            $payload['lastName'],
            $payload['suffix'],
            $payload['birthDate'],
            $payload['birthPlace'],
            $payload['age'],
            $payload['sex'],
            $payload['civilStatus'],
            $payload['nationality'],
            $payload['facebook'],
            $payload['cellPhone1'],
            $payload['cellPhone2'],
            $payload['address'],
            $payload['occupation'],
            $payload['employer'],
            $payload['workAddress'],
            $payload['workId'],
            $payload['note'],
            $payload['status'],
            $memberId
        );
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    public function incrementRestructureCountAndMarkRestructured(int $memberId): bool
    {
        $statement = $this->db->prepare(
            "UPDATE membertbl
             SET status = 'Restructured', restructCount = COALESCE(restructCount, 0) + 1
             WHERE memberId = ?"
        );

        if (!$statement) {
            return false;
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    public function restructureCount(int $memberId): int
    {
        $statement = $this->db->prepare('SELECT COALESCE(restructCount, 0) AS restructCount FROM membertbl WHERE memberId = ? LIMIT 1');

        if (!$statement) {
            return 0;
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return (int) ($row['restructCount'] ?? 0);
    }

    public function deleteMemberCascade(int $memberId): bool
    {
        $this->db->begin_transaction();

        try {
            $paymentStatement = $this->db->prepare('DELETE FROM paymenttbl WHERE memberId = ?');
            $membershipStatement = $this->db->prepare('DELETE FROM membershipdata WHERE memberId = ?');
            $memberStatement = $this->db->prepare('DELETE FROM membertbl WHERE memberId = ?');

            if (!$paymentStatement || !$membershipStatement || !$memberStatement) {
                throw new RuntimeException('Unable to prepare member cascade delete.');
            }

            $paymentStatement->bind_param('i', $memberId);
            $paymentStatement->execute();
            $paymentStatement->close();

            $membershipStatement->bind_param('i', $memberId);
            $membershipStatement->execute();
            $membershipStatement->close();

            $memberStatement->bind_param('i', $memberId);
            $memberStatement->execute();
            $memberDeleted = $memberStatement->affected_rows > 0;
            $memberStatement->close();

            $this->db->commit();

            return $memberDeleted;
        } catch (Throwable $exception) {
            $this->db->rollback();

            return false;
        }
    }

    public function updateMemberUpload(int $memberId, string $fileName): bool
    {
        $statement = $this->db->prepare('UPDATE membertbl SET upload = ? WHERE memberId = ?');

        if (!$statement) {
            return false;
        }

        $statement->bind_param('si', $fileName, $memberId);
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    private function countDistinctMembers(?int $employeeId = null, ?string $status = null): int
    {
        $sql = 'SELECT COUNT(DISTINCT md.memberId) AS total FROM membershipdata md WHERE 1 = 1';
        $types = '';
        $params = [];

        if ($employeeId !== null) {
            $sql .= ' AND md.referringId = ?';
            $types .= 'i';
            $params[] = $employeeId;
        }

        if ($status === 'paid') {
            $sql .= " AND EXISTS (SELECT 1 FROM paymenttbl p WHERE p.memberId = md.memberId AND p.status = 'paid' AND p.paymentDate = ?)";
            $types .= 's';
            $params[] = date('m/d/Y');
        } elseif ($status === 'unpaid') {
            $sql .= " AND EXISTS (SELECT 1 FROM paymenttbl p WHERE p.memberId = md.memberId AND p.status = 'unpaid' AND p.dueDate = ?)";
            $types .= 's';
            $params[] = date('m/d/Y');
        }

        if ($employeeId === null && $status === null) {
            $result = $this->db->query('SELECT COUNT(DISTINCT memberId) AS total FROM membershipdata');
            $row = $result ? $result->fetch_assoc() : null;

            return (int) ($row['total'] ?? 0);
        }

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            return 0;
        }

        bindStatementParams($statement, $types, $params);

        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return (int) ($row['total'] ?? 0);
    }
}

final class PaymentRepository
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function listPaidPayments(int $limit = 50, int $offset = 0, string $search = ''): array
    {
        $limit = min(max(1, $limit), 100);
        $offset = max(0, $offset);
        $types = '';
        $params = [];
        $searchSql = $this->paidPaymentSearchSql($search, $types, $params);
        $sql = "
            SELECT
                p.paymentId,
                p.memberId,
                p.employeeId,
                p.dueDate,
                p.paymentDate,
                p.orNumber,
                p.amount,
                p.payAgent,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                e.fullName AS employeeName
            FROM paymenttbl p
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            LEFT JOIN employeetbl e ON e.employeeId = p.employeeId
            WHERE p.status = 'paid' {$searchSql}
            ORDER BY STR_TO_DATE(p.paymentDate, '%m/%d/%Y') DESC, p.paymentId DESC
            LIMIT ? OFFSET ?
        ";

        $types .= 'ii';
        $params[] = $limit;
        $params[] = $offset;
        $statement = $this->db->prepare($sql);

        if (!$statement) {
            throw new RuntimeException('Unable to prepare the paid payments list.');
        }

        bindStatementParams($statement, $types, $params);

        if (!$statement->execute()) {
            $statement->close();
            throw new RuntimeException('Unable to load the paid payments list.');
        }

        $result = $statement->get_result();
        $payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $payments;
    }

    public function paidPaymentsSummary(string $search = ''): array
    {
        $types = '';
        $params = [];
        $searchSql = $this->paidPaymentSearchSql($search, $types, $params);
        $statement = $this->db->prepare(
            "SELECT COUNT(*) AS totalCount, COALESCE(SUM(p.amount), 0) AS totalAmount
             FROM paymenttbl p
             LEFT JOIN membertbl m ON m.memberId = p.memberId
             LEFT JOIN employeetbl e ON e.employeeId = p.employeeId
             WHERE p.status = 'paid' {$searchSql}"
        );

        if (!$statement) {
            throw new RuntimeException('Unable to prepare the paid payments summary.');
        }

        if ($types !== '') {
            bindStatementParams($statement, $types, $params);
        }

        if (!$statement->execute()) {
            $statement->close();
            throw new RuntimeException('Unable to load the paid payments summary.');
        }

        $result = $statement->get_result();
        $summary = $result ? $result->fetch_assoc() : null;
        $statement->close();

        if (!$summary) {
            throw new RuntimeException('Paid payments summary was unavailable.');
        }

        return $summary;
    }

    private function paidPaymentSearchSql(string $search, string &$types, array &$params): string
    {
        $search = trim($search);

        if ($search === '') {
            return '';
        }

        $pattern = '%' . $search . '%';
        $types .= 'ssssss';
        array_push($params, $pattern, $pattern, $pattern, $pattern, $pattern, $pattern);

        return " AND (
            CAST(p.memberId AS CHAR) LIKE ?
            OR p.orNumber LIKE ?
            OR p.paymentDate LIKE ?
            OR p.dueDate LIKE ?
            OR CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) LIKE ?
            OR e.fullName LIKE ?
        )";
    }

    private function unpaidPaymentSearchSql(string $search, string &$types, array &$params): string
    {
        $search = trim($search);

        if ($search === '') {
            return '';
        }

        $pattern = '%' . $search . '%';
        $types .= 'ss';
        $params[] = $pattern;
        $params[] = $pattern;

        return " AND (
            CAST(p.memberId AS CHAR) LIKE ?
            OR CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) LIKE ?
        )";
    }

    public function listMemberPayments(int $memberId, ?string $status = null): array
    {
        $sql = "
            SELECT
                p.paymentId,
                p.memberId,
                p.membershipId,
                p.employeeId,
                p.dueDate,
                p.paymentDate,
                p.orNumber,
                p.amount,
                p.status,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                e.fullName AS employeeName
            FROM paymenttbl p
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            LEFT JOIN employeetbl e ON e.employeeId = p.employeeId
            WHERE p.memberId = ?
        ";

        $types = 'i';
        $params = [$memberId];

        if ($status !== null) {
            $sql .= ' AND p.status = ?';
            $types .= 's';
            $params[] = $status;
        }

        $sql .= " ORDER BY STR_TO_DATE(p.dueDate, '%m/%d/%Y') ASC, p.paymentId ASC";

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $params);
        $statement->execute();
        $result = $statement->get_result();
        $payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $payments;
    }

    public function listUnpaidPayments(
        int $limit = 50,
        int $offset = 0,
        string $sortBy = 'dueDate',
        string $search = ''
    ): array
    {
        $limit = min(max(1, $limit), 100);
        $offset = max(0, $offset);
        $orderBy = "STR_TO_DATE(p.dueDate, '%m/%d/%Y') ASC, p.paymentId ASC";

        if ($sortBy === 'memberId') {
            $orderBy = 'p.memberId ASC, p.paymentId ASC';
        }

        $types = '';
        $params = [];
        $searchSql = $this->unpaidPaymentSearchSql($search, $types, $params);
        $sql = "
            SELECT
                p.paymentId,
                p.memberId,
                p.membershipId,
                p.amount,
                p.dueDate,
                p.status,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                COALESCE((
                    SELECT SUM(paid.amount)
                    FROM paymenttbl paid
                    WHERE paid.membershipId = p.membershipId
                      AND paid.status = 'paid'
                ), 0) AS paidAmount
            FROM paymenttbl p
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            WHERE p.status = 'unpaid' {$searchSql}
            ORDER BY {$orderBy}
            LIMIT ? OFFSET ?
        ";

        $types .= 'ii';
        $params[] = $limit;
        $params[] = $offset;
        $statement = $this->db->prepare($sql);

        if (!$statement) {
            throw new RuntimeException('Unable to prepare unpaid payments list.');
        }

        bindStatementParams($statement, $types, $params);

        if (!$statement->execute()) {
            $statement->close();
            throw new RuntimeException('Unable to load unpaid payments list.');
        }

        $result = $statement->get_result();
        $payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $payments;
    }

    public function countUnpaidPayments(string $search = ''): int
    {
        $types = '';
        $params = [];
        $searchSql = $this->unpaidPaymentSearchSql($search, $types, $params);
        $statement = $this->db->prepare(
            "SELECT COUNT(*) AS totalCount
             FROM paymenttbl p
             LEFT JOIN membertbl m ON m.memberId = p.memberId
             WHERE p.status = 'unpaid' {$searchSql}"
        );

        if (!$statement) {
            throw new RuntimeException('Unable to prepare unpaid payments count.');
        }

        if ($types !== '') {
            bindStatementParams($statement, $types, $params);
        }

        if (!$statement->execute()) {
            $statement->close();
            throw new RuntimeException('Unable to count unpaid payments.');
        }

        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return (int) ($row['totalCount'] ?? 0);
    }

    public function listDuePayments(?string $dateRange = null, ?string $setDueDate = null): array
    {
        $dates = $this->resolveDueDates($dateRange, $setDueDate);

        if ($dates === []) {
            return [];
        }

        $placeholders = implode(', ', array_fill(0, count($dates), '?'));
        $types = str_repeat('s', count($dates));
        $sql = "
            SELECT
                p.paymentId,
                p.memberId,
                p.membershipId,
                p.employeeId,
                p.dueDate,
                p.paymentDate,
                p.orNumber,
                p.amount,
                p.status,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                e.fullName AS employeeName,
                COALESCE(paidTotals.paidAmount, 0) AS paidAmount,
                COALESCE(paidTotals.paidCount, 0) AS paidCount
            FROM paymenttbl p
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            LEFT JOIN employeetbl e ON e.employeeId = p.employeeId
            LEFT JOIN (
                SELECT membershipId, SUM(amount) AS paidAmount, COUNT(*) AS paidCount
                FROM paymenttbl
                WHERE status = 'paid'
                GROUP BY membershipId
            ) AS paidTotals ON paidTotals.membershipId = p.membershipId
            WHERE p.dueDate IN ({$placeholders})
            ORDER BY STR_TO_DATE(p.dueDate, '%m/%d/%Y') ASC, p.memberId ASC, p.paymentId ASC
        ";

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $dates);
        $statement->execute();
        $result = $statement->get_result();
        $payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $payments;
    }

    public function listSalesReportPayments(?string $dateRange = null): array
    {
        $dates = $this->resolvePaymentDates($dateRange);

        if ($dates === []) {
            return [];
        }

        return $this->listPaymentsByPaymentDates($dates);
    }

    public function listCommissionReportPayments(?string $dateRange = null): array
    {
        $payments = $this->listSalesReportPayments($dateRange);
        $paidCounts = $this->paidCountsForMembers(array_column($payments, 'memberId'));

        foreach ($payments as &$payment) {
            $paidCount = $paidCounts[(int) $payment['memberId']] ?? 0;
            $rate = $paidCount <= 12 ? 0.5 : 0.25;
            $payment['paidCount'] = $paidCount;
            $payment['agentCommission'] = (float) $payment['amount'] * $rate;
        }
        unset($payment);

        return $payments;
    }

    public function listCoordinatorArds(int $employeeId, string $month, string $year): array
    {
        $statement = $this->db->prepare(
            "SELECT
                p.paymentId,
                p.memberId,
                p.employeeId,
                p.dueDate,
                p.paymentDate,
                p.payAgent,
                p.amount,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName
             FROM paymenttbl p
             LEFT JOIN membertbl m ON m.memberId = p.memberId
             WHERE p.employeeId = ?
               AND p.status = 'paid'
               AND p.dueDate LIKE CONCAT(?, '/%', ?)
             ORDER BY STR_TO_DATE(p.dueDate, '%m/%d/%Y') ASC, p.paymentId DESC"
        );

        if (!$statement) {
            return [];
        }

        $statement->bind_param('iss', $employeeId, $month, $year);
        $statement->execute();
        $result = $statement->get_result();
        $payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();
        $paidCounts = $this->paidCountsForMembers(array_column($payments, 'memberId'));

        foreach ($payments as &$payment) {
            $paidCount = $paidCounts[(int) $payment['memberId']] ?? 0;
            $commission = 0.0;

            if ((string) $payment['payAgent'] === 'Coordinator') {
                $commissionRate = $paidCount <= 12 ? 0.5 : 0.25;
                $commission = (float) $payment['amount'] * $commissionRate;
            }

            $payment['commission'] = $commission;
            $payment['netAmount'] = (float) $payment['amount'] - $commission;
        }
        unset($payment);

        return $payments;
    }

    public function listCoordinatorCollectibles(int $employeeId, int $limit = 51, int $offset = 0): array
    {
        $limit = min(max(1, $limit), 101);
        $offset = max(0, $offset);
        $statement = $this->db->prepare(
            "SELECT
                oldestPayment.paymentId,
                collectible.memberId,
                collectible.employeeId,
                oldestPayment.dueDate,
                oldestPayment.amount,
                oldestPayment.status,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                COALESCE(NULLIF(m.address, ''), '') AS address,
                COALESCE(NULLIF(m.cellPhone1, ''), '') AS memberNumber,
                COALESCE(NULLIF(m.status, ''), '') AS memberStatus,
                collectible.monthsLate,
                DATE_FORMAT(collectible.oldestDueDate, '%m/%d/%Y') AS oldestDueDate
             FROM (
                SELECT employeeId, memberId,
                       MIN(STR_TO_DATE(dueDate, '%m/%d/%Y')) AS oldestDueDate,
                       COUNT(*) AS monthsLate
                FROM paymenttbl
                WHERE employeeId = ?
                  AND status = 'unpaid'
                  AND STR_TO_DATE(dueDate, '%m/%d/%Y') <= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
                GROUP BY employeeId, memberId
             ) AS collectible
             JOIN paymenttbl oldestPayment ON oldestPayment.paymentId = (
                SELECT p2.paymentId
                FROM paymenttbl p2
                WHERE p2.employeeId = collectible.employeeId
                  AND p2.memberId = collectible.memberId
                  AND p2.status = 'unpaid'
                  AND STR_TO_DATE(p2.dueDate, '%m/%d/%Y') = collectible.oldestDueDate
                ORDER BY p2.paymentId ASC
                LIMIT 1
             )
             LEFT JOIN membertbl m ON m.memberId = collectible.memberId
             ORDER BY collectible.monthsLate DESC, memberName ASC
             LIMIT ? OFFSET ?"
        );

        if (!$statement) {
            return [];
        }

        $statement->bind_param('iii', $employeeId, $limit, $offset);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        foreach ($rows as &$row) {
            $row['collectibleAmount'] = (float) $row['amount'];
            $row['monthsLate'] = (int) $row['monthsLate'];
        }
        unset($row);

        return $rows;
    }

    public function listDormantAccounts(int $limit = 51, int $offset = 0): array
    {
        $limit = min(max(1, $limit), 101);
        $offset = max(0, $offset);
        $statement = $this->db->prepare(
            "
            SELECT
                p.paymentId,
                p.memberId,
                p.membershipId,
                p.dueDate,
                p.amount,
                p.status,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                COALESCE(NULLIF(m.status, ''), '') AS memberStatus,
                COALESCE((
                    SELECT SUM(paid.amount)
                    FROM paymenttbl paid
                    WHERE paid.memberId = p.memberId AND paid.status = 'paid'
                ), 0) AS paidAmount,
                COALESCE((
                    SELECT COUNT(*)
                    FROM paymenttbl paid
                    WHERE paid.memberId = p.memberId AND paid.status = 'paid'
                ), 0) AS paidCount
            FROM paymenttbl p
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            WHERE p.status = 'unpaid'
              AND (
                  EXISTS (
                      SELECT 1
                      FROM paymenttbl qualified
                      WHERE qualified.memberId = p.memberId
                        AND qualified.status = 'unpaid'
                        AND STR_TO_DATE(qualified.dueDate, '%m/%d/%Y') <= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
                  )
                  OR LOWER(COALESCE(NULLIF(m.status, ''), '')) = 'forfeited'
              )
            ORDER BY STR_TO_DATE(p.dueDate, '%m/%d/%Y') ASC, p.memberId ASC, p.paymentId ASC
            LIMIT ? OFFSET ?
            "
        );

        if (!$statement) {
            return [];
        }

        $statement->bind_param('ii', $limit, $offset);
        $statement->execute();
        $result = $statement->get_result();
        $accounts = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $row['monthsLate'] = $this->monthsLateFromDueDate((string) ($row['dueDate'] ?? ''));
                $accounts[] = $row;
            }
        }
        $statement->close();

        return $accounts;
    }

    public function listAccountsForRecalculation(
        int $limit = 26,
        int $offset = 0,
        ?int $memberId = null,
        ?int $employeeId = null,
        string $search = ''
    ): array
    {
        $limit = min(max(1, $limit), 101);
        $offset = max(0, $offset);
        $sql = "
            SELECT
                md.membershipId,
                md.memberId,
                md.membershipType,
                md.modeOfPayment,
                md.referringId,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                COALESCE(NULLIF(m.status, ''), '') AS memberStatus,
                COALESCE(paymentTotals.paidAmount, 0) AS paidAmount,
                COALESCE(paymentTotals.pastDueAmount, 0) AS pastDueAmount,
                COALESCE(paymentTotals.unpaidCount, 0) AS unpaidCount,
                CASE
                    WHEN md.membershipType = 'Gold' THEN 21600
                    WHEN md.membershipType = 'Silver' THEN 12000
                    ELSE 0
                END AS contractTotal,
                COALESCE(lastPay.latestPaymentDate, '') AS latestPaymentDate
            FROM membershipdata md
            LEFT JOIN membertbl m ON m.memberId = md.memberId
            LEFT JOIN (
                SELECT
                    membershipId,
                    SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) AS paidAmount,
                    SUM(CASE
                        WHEN status = 'unpaid'
                         AND STR_TO_DATE(dueDate, '%m/%d/%Y') <= CURDATE()
                        THEN amount ELSE 0
                    END) AS pastDueAmount,
                    SUM(CASE WHEN status = 'unpaid' THEN 1 ELSE 0 END) AS unpaidCount
                FROM paymenttbl
                WHERE membershipId IN (
                    SELECT membershipId
                    FROM membershipdata
                    WHERE membershipType IN ('Gold', 'Silver')
                )
                GROUP BY membershipId
            ) AS paymentTotals ON paymentTotals.membershipId = md.membershipId
            LEFT JOIN (
                SELECT memberId,
                       DATE_FORMAT(MAX(STR_TO_DATE(paymentDate, '%m/%d/%Y')), '%m/%d/%Y') AS latestPaymentDate
                FROM paymenttbl
                WHERE status = 'paid'
                GROUP BY memberId
            ) AS lastPay ON lastPay.memberId = md.memberId
            WHERE md.membershipType IN ('Gold', 'Silver')
              AND (
                  COALESCE(paymentTotals.unpaidCount, 0) > 0
                  OR LOWER(COALESCE(NULLIF(m.status, ''), '')) = 'forfeited'
                  OR LOWER(COALESCE(NULLIF(m.status, ''), '')) = 'active'
              )
        ";

        $types = '';
        $params = [];

        if ($memberId !== null) {
            $sql .= ' AND md.memberId = ?';
            $types .= 'i';
            $params[] = $memberId;
        }

        if ($employeeId !== null) {
            $sql .= ' AND CAST(md.referringId AS UNSIGNED) = ?';
            $types .= 'i';
            $params[] = $employeeId;
        }

        if ($search !== '') {
            $sql .= " AND CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) LIKE ?";
            $types .= 's';
            $params[] = '%' . $search . '%';
        }

        $sql .= "
            ORDER BY
                CASE WHEN LOWER(COALESCE(NULLIF(m.status, ''), '')) = 'forfeited' THEN 0 ELSE 1 END,
                COALESCE(paymentTotals.pastDueAmount, 0) DESC,
                m.lastName ASC,
                m.firstName ASC
            LIMIT ? OFFSET ?
        ";
        $types .= 'ii';
        $params[] = $limit;
        $params[] = $offset;

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            throw new RuntimeException('Unable to prepare accounts for recalculation.');
        }

        bindStatementParams($statement, $types, $params);

        if (!$statement->execute()) {
            $statement->close();
            throw new RuntimeException('Unable to load accounts for recalculation.');
        }

        $result = $statement->get_result();
        $accounts = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $accounts;
    }

    public function previewMembershipRecalculation(
        int $memberId,
        ?string $modeOfPayment = null,
        ?int $employeeId = null
    ): ?array
    {
        $accounts = $this->listAccountsForRecalculation(1, 0, $memberId, $employeeId);
        $account = $accounts[0] ?? null;

        if (!$account) {
            return null;
        }

        $modeOfPayment ??= (string) $account['modeOfPayment'];
        $membershipType = (string) $account['membershipType'];
        $schedule = $this->membershipScheduleDefinition($membershipType, $modeOfPayment);

        if ($schedule === null) {
            return null;
        }

        $amounts = $this->calculateRecalculationAmounts(
            (int) $account['contractTotal'],
            (int) $account['paidAmount'],
            (int) $account['pastDueAmount'],
            (int) $schedule['amount']
        );
        $futureBalance = $amounts['remainingBalance'] - $amounts['amountDueNow'];

        $account['remainingBalance'] = $amounts['remainingBalance'];
        $account['pastDueAmount'] = $amounts['pastDueAmount'];
        $account['amountDueNow'] = $amounts['amountDueNow'];
        $account['newInstallmentAmount'] = (int) $schedule['amount'];
        $account['futureBalance'] = $futureBalance;
        $account['upcomingInstallmentAmount'] = min((int) $schedule['amount'], $futureBalance);
        $account['futureInstallmentCount'] = $futureBalance > 0
            ? (int) ceil($futureBalance / (int) $schedule['amount'])
            : 0;
        $account['nextDueDate'] = $futureBalance > 0
            ? $this->addMonthsToDate(date('m/d/Y'), (int) $schedule['months'])
            : null;
        $account['newModeOfPayment'] = $modeOfPayment;

        return $account;
    }

    public function recalculateMembershipSchedule(
        int $memberId,
        string $modeOfPayment,
        ?int $employeeId = null
    ): int
    {
        $this->db->begin_transaction();

        try {
            $membershipSql = 'SELECT membershipId, referringId, membershipType
                              FROM membershipdata
                              WHERE memberId = ?';

            if ($employeeId !== null) {
                $membershipSql .= ' AND CAST(referringId AS UNSIGNED) = ?';
            }

            $membershipSql .= ' LIMIT 1 FOR UPDATE';
            $membershipStatement = $this->db->prepare($membershipSql);

            if (!$membershipStatement) {
                throw new RuntimeException('Unable to prepare membership lookup.');
            }

            if ($employeeId !== null) {
                $membershipStatement->bind_param('ii', $memberId, $employeeId);
            } else {
                $membershipStatement->bind_param('i', $memberId);
            }

            if (!$membershipStatement->execute()) {
                throw new RuntimeException('Unable to load membership.');
            }

            $membershipResult = $membershipStatement->get_result();
            $membership = $membershipResult ? $membershipResult->fetch_assoc() : null;
            $membershipStatement->close();

            if (!$membership) {
                throw new RuntimeException('Membership was not found.');
            }

            $membershipId = (int) $membership['membershipId'];
            $employeeId = (int) $membership['referringId'];
            $membershipType = (string) $membership['membershipType'];
            $schedule = $this->membershipScheduleDefinition($membershipType, $modeOfPayment);

            if ($schedule === null) {
                throw new InvalidArgumentException('Choose a valid payment scheme.');
            }

            $totalsStatement = $this->db->prepare(
                "SELECT
                    COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS paidAmount,
                    COALESCE(SUM(CASE
                        WHEN status = 'unpaid'
                         AND STR_TO_DATE(dueDate, '%m/%d/%Y') <= CURDATE()
                        THEN amount ELSE 0
                    END), 0) AS pastDueAmount
                 FROM paymenttbl
                 WHERE membershipId = ?"
            );

            if (!$totalsStatement) {
                throw new RuntimeException('Unable to prepare payment totals lookup.');
            }

            $totalsStatement->bind_param('i', $membershipId);

            if (!$totalsStatement->execute()) {
                throw new RuntimeException('Unable to load payment totals.');
            }

            $totalsResult = $totalsStatement->get_result();
            $totals = $totalsResult ? $totalsResult->fetch_assoc() : [];
            $totalsStatement->close();

            $contractTotal = $membershipType === 'Gold' ? 21600 : 12000;
            $amounts = $this->calculateRecalculationAmounts(
                $contractTotal,
                (int) ($totals['paidAmount'] ?? 0),
                (int) ($totals['pastDueAmount'] ?? 0),
                (int) $schedule['amount']
            );
            $remainingBalance = $amounts['remainingBalance'];
            $amountDueNow = $amounts['amountDueNow'];

            $deleteStatement = $this->db->prepare(
                "DELETE FROM paymenttbl WHERE membershipId = ? AND status = 'unpaid'"
            );

            if (!$deleteStatement) {
                throw new RuntimeException('Unable to prepare old schedule removal.');
            }

            $deleteStatement->bind_param('i', $membershipId);

            if (!$deleteStatement->execute()) {
                throw new RuntimeException('Unable to remove the old schedule.');
            }

            $deleteStatement->close();

            $insertStatement = $this->db->prepare(
                'INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );

            if (!$insertStatement) {
                throw new RuntimeException('Unable to prepare the recalculated schedule.');
            }

            $dueDate = date('m/d/Y');
            $paymentDate = '';
            $status = 'unpaid';
            $orNumber = '0';
            $immediatePaymentId = 0;
            $installmentAmount = (int) $schedule['amount'];
            $intervalMonths = (int) $schedule['months'];

            if ($installmentAmount <= 0) {
                throw new InvalidArgumentException('Invalid installment amount for the selected payment scheme.');
            }

            if ($intervalMonths <= 0) {
                throw new InvalidArgumentException('Invalid installment interval for the selected payment scheme.');
            }

            if ($amountDueNow > 0) {
                $amount = $amountDueNow;
                $insertStatement->bind_param(
                    'iiississ',
                    $employeeId,
                    $memberId,
                    $membershipId,
                    $dueDate,
                    $paymentDate,
                    $amount,
                    $status,
                    $orNumber
                );

                if (!$insertStatement->execute()) {
                    throw new RuntimeException('Unable to create the amount due now.');
                }

                $immediatePaymentId = (int) $this->db->insert_id;
            }

            $futureBalance = $remainingBalance - $amountDueNow;
            $installmentCount = 0;
            $maxInstallments = 1000;

            while ($futureBalance > 0) {
                if ($installmentCount++ >= $maxInstallments) {
                    throw new RuntimeException('Recalculated schedule exceeded the maximum installment count.');
                }

                $dueDate = $this->addMonthsToDate($dueDate, $intervalMonths);
                $amount = min($installmentAmount, $futureBalance);
                $insertStatement->bind_param(
                    'iiississ',
                    $employeeId,
                    $memberId,
                    $membershipId,
                    $dueDate,
                    $paymentDate,
                    $amount,
                    $status,
                    $orNumber
                );

                if (!$insertStatement->execute()) {
                    throw new RuntimeException('Unable to create a future installment.');
                }

                $futureBalance -= $amount;
            }

            $insertStatement->close();

            $membershipUpdate = $this->db->prepare(
                'UPDATE membershipdata SET modeOfPayment = ? WHERE membershipId = ?'
            );

            if (!$membershipUpdate) {
                throw new RuntimeException('Unable to prepare payment scheme update.');
            }

            $membershipUpdate->bind_param('si', $modeOfPayment, $membershipId);

            if (!$membershipUpdate->execute()) {
                throw new RuntimeException('Unable to update the payment scheme.');
            }

            $membershipUpdate->close();

            $memberUpdate = $this->db->prepare("UPDATE membertbl SET status = 'Active' WHERE memberId = ?");

            if (!$memberUpdate) {
                throw new RuntimeException('Unable to prepare member reactivation.');
            }

            $memberUpdate->bind_param('i', $memberId);

            if (!$memberUpdate->execute()) {
                throw new RuntimeException('Unable to reactivate the member.');
            }

            $memberUpdate->close();
            $this->db->commit();

            return $immediatePaymentId;
        } catch (Throwable $exception) {
            $this->db->rollback();
            throw $exception;
        }
    }

    public function listStagnantAccounts(): array
    {
        $dates = [date('m/d/Y', strtotime('-1 month'))];

        return $this->listUnpaidAccountsByDueDates($dates);
    }

    public function listCollectibleAccounts(int $limit = 51, int $offset = 0): array
    {
        $limit = min(max(1, $limit), 101);
        $offset = max(0, $offset);
        $sql = "
            SELECT
                oldestPayment.paymentId,
                collectible.memberId,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                COALESCE(e.fullName, '') AS employeeName,
                COALESCE(NULLIF(m.address, ''), '') AS address,
                COALESCE(NULLIF(e.phoneNumber, ''), '') AS contactNumber,
                oldestPayment.amount AS collectibleAmount,
                collectible.monthsLate,
                oldestPayment.dueDate AS oldestDueDate
            FROM (
                SELECT memberId,
                       MIN(STR_TO_DATE(dueDate, '%m/%d/%Y')) AS oldestDueDate,
                       COUNT(*) AS monthsLate
                FROM paymenttbl
                WHERE status = 'unpaid'
                  AND STR_TO_DATE(dueDate, '%m/%d/%Y') <= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
                GROUP BY memberId
            ) AS collectible
            JOIN paymenttbl oldestPayment ON oldestPayment.paymentId = (
                SELECT p2.paymentId
                FROM paymenttbl p2
                WHERE p2.memberId = collectible.memberId
                  AND p2.status = 'unpaid'
                  AND STR_TO_DATE(p2.dueDate, '%m/%d/%Y') = collectible.oldestDueDate
                ORDER BY p2.paymentId ASC
                LIMIT 1
            )
            LEFT JOIN membertbl m ON m.memberId = collectible.memberId
            LEFT JOIN employeetbl e ON e.employeeId = oldestPayment.employeeId
            ORDER BY collectible.monthsLate DESC, memberName ASC
            LIMIT ? OFFSET ?
        ";

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            throw new RuntimeException('Unable to prepare collectible accounts list.');
        }

        $statement->bind_param('ii', $limit, $offset);

        if (!$statement->execute()) {
            $statement->close();
            throw new RuntimeException('Unable to load collectible accounts list.');
        }

        $result = $statement->get_result();
        $accounts = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $accounts;
    }

    public function listMaturedAccounts(int $limit = 51, int $offset = 0): array
    {
        $limit = min(max(1, $limit), 101);
        $offset = max(0, $offset);
        $sql = "
            SELECT
                p.memberId,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                COUNT(*) AS paidCount,
                COALESCE(SUM(p.amount), 0) AS paidAmount
            FROM paymenttbl p
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            WHERE p.status = 'paid'
            GROUP BY p.memberId, m.firstName, m.middleName, m.lastName
            HAVING COUNT(*) >= 12
            ORDER BY m.lastName ASC, m.firstName ASC, p.memberId DESC
            LIMIT ? OFFSET ?
        ";

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            throw new RuntimeException('Unable to prepare matured accounts list.');
        }

        $statement->bind_param('ii', $limit, $offset);

        if (!$statement->execute()) {
            $statement->close();
            throw new RuntimeException('Unable to load matured accounts list.');
        }

        $result = $statement->get_result();
        $accounts = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $accounts;
    }

    public function listPaidPaymentsGroupedByEmployee(int $limit = 50, int $offset = 0): array
    {
        $limit = min(max(1, $limit), 100);
        $offset = max(0, $offset);
        $sql = "
            SELECT
                e.employeeId,
                e.fullName AS employeeName,
                p.paymentId,
                p.memberId,
                p.dueDate,
                p.amount,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName
            FROM employeetbl e
            INNER JOIN paymenttbl p ON p.employeeId = e.employeeId AND p.status = 'paid'
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            ORDER BY e.fullName ASC, STR_TO_DATE(p.dueDate, '%m/%d/%Y') DESC, p.paymentId DESC
            LIMIT ? OFFSET ?
        ";

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            throw new RuntimeException('Unable to prepare agent payment list.');
        }

        $statement->bind_param('ii', $limit, $offset);

        if (!$statement->execute()) {
            $statement->close();
            throw new RuntimeException('Unable to load agent payment list.');
        }

        $result = $statement->get_result();
        $grouped = [];

        while ($result && ($row = $result->fetch_assoc())) {
            $employeeId = (int) ($row['employeeId'] ?? 0);

            if (!isset($grouped[$employeeId])) {
                $grouped[$employeeId] = [
                    'employeeId' => $employeeId,
                    'employeeName' => (string) ($row['employeeName'] ?? ''),
                    'payments' => [],
                ];
            }

            if (!empty($row['paymentId'])) {
                $grouped[$employeeId]['payments'][] = $row;
            }
        }
        $statement->close();

        return array_values($grouped);
    }

    public function updateMembershipDetail(int $memberId, array $payload): bool
    {
        $this->db->begin_transaction();

        try {
            $membershipStatement = $this->db->prepare(
                'UPDATE membershipdata
                 SET beneficiaryFullName = ?, beneficiaryAge = ?, beneficiaryRelationship = ?, beneficiaryAddress = ?, referringId = ?
                 WHERE memberId = ?'
            );

            if (!$membershipStatement) {
                throw new RuntimeException('Unable to prepare membership update.');
            }

            $membershipStatement->bind_param(
                'ssssii',
                $payload['beneficiaryFullName'],
                $payload['beneficiaryAge'],
                $payload['beneficiaryRelationship'],
                $payload['beneficiaryAddress'],
                $payload['referringId'],
                $memberId
            );
            $membershipStatement->execute();
            $membershipStatement->close();

            $paymentStatement = $this->db->prepare('UPDATE paymenttbl SET employeeId = ? WHERE memberId = ?');

            if (!$paymentStatement) {
                throw new RuntimeException('Unable to prepare payment employee update.');
            }

            $paymentStatement->bind_param('ii', $payload['referringId'], $memberId);
            $paymentStatement->execute();
            $paymentStatement->close();

            $this->db->commit();

            return true;
        } catch (Throwable $exception) {
            $this->db->rollback();

            return false;
        }
    }

    public function findMembershipDetail(int $memberId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT md.*, e.fullName AS referringName, CONCAT_WS(\' \', m.firstName, m.middleName, m.lastName) AS memberName
             FROM membershipdata md
             LEFT JOIN employeetbl e ON e.employeeId = md.referringId
             LEFT JOIN membertbl m ON m.memberId = md.memberId
             WHERE md.memberId = ?
             LIMIT 1'
        );

        if (!$statement) {
            return null;
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return $row ?: null;
    }

    public function setMembershipUsageStatus(int $membershipId, string $status): bool
    {
        $statement = $this->db->prepare('UPDATE membershipdata SET status = ? WHERE membershipId = ?');

        if (!$statement) {
            return false;
        }

        $statement->bind_param('si', $status, $membershipId);
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    public function updateMembershipApplicationAndType(int $memberId, string $applicationFormNumber, ?string $membershipType = null): bool
    {
        if ($membershipType !== null && $membershipType !== '') {
            $statement = $this->db->prepare(
                'UPDATE membershipdata SET applicationFormNumber = ?, membershipType = ? WHERE memberId = ?'
            );

            if (!$statement) {
                return false;
            }

            $statement->bind_param('ssi', $applicationFormNumber, $membershipType, $memberId);
        } else {
            $statement = $this->db->prepare(
                'UPDATE membershipdata SET applicationFormNumber = ? WHERE memberId = ?'
            );

            if (!$statement) {
                return false;
            }

            $statement->bind_param('si', $applicationFormNumber, $memberId);
        }

        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    public function createMembershipWithSchedule(array $payload): ?int
    {
        $schedule = $this->membershipScheduleDefinition(
            (string) $payload['membershipType'],
            (string) $payload['modeOfPayment']
        );

        if ($schedule === null) {
            return null;
        }

        $this->db->begin_transaction();

        try {
            $membershipStatement = $this->db->prepare(
                'INSERT INTO membershipdata (
                    memberId, applicationDate, applicationFormNumber, membershipType, modeOfPayment,
                    paymentMethod, referringId, beneficiaryFullName, beneficiaryAge, beneficiaryAddress, beneficiaryRelationship
                 ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );

            if (!$membershipStatement) {
                throw new RuntimeException('Unable to prepare membership insert.');
            }

            $membershipStatement->bind_param(
                'isssssissss',
                $payload['memberId'],
                $payload['applicationDate'],
                $payload['applicationFormNumber'],
                $payload['membershipType'],
                $payload['modeOfPayment'],
                $payload['paymentMethod'],
                $payload['referringId'],
                $payload['beneficiaryFullName'],
                $payload['beneficiaryAge'],
                $payload['beneficiaryAddress'],
                $payload['beneficiaryRelationship']
            );
            $membershipStatement->execute();
            $membershipId = (int) $this->db->insert_id;
            $membershipStatement->close();

            $paymentStatement = $this->db->prepare(
                'INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );

            if (!$paymentStatement) {
                throw new RuntimeException('Unable to prepare payment insert.');
            }

            $dueDate = (string) $payload['applicationDate'];
            $paymentDate = '';
            $status = 'unpaid';
            $orNumber = '0';
            $amount = (string) $schedule['amount'];

            for ($i = 0; $i < $schedule['count']; $i++) {
                $dueDate = date('m/d/Y', strtotime('+' . $schedule['months'] . ' month', strtotime($dueDate)));

                $paymentStatement->bind_param(
                    'iiisssss',
                    $payload['referringId'],
                    $payload['memberId'],
                    $membershipId,
                    $dueDate,
                    $paymentDate,
                    $amount,
                    $status,
                    $orNumber
                );
                $paymentStatement->execute();
            }

            $paymentStatement->close();
            $this->db->commit();

            return $membershipId;
        } catch (Throwable $exception) {
            $this->db->rollback();

            return null;
        }
    }

    public function rebuildRemainingSchedule(
        int $memberId,
        int $membershipId,
        int $employeeId,
        string $membershipType,
        string $modeOfPayment
    ): bool {
        $paidTotal = $this->paidAmountForMember($memberId);
        $targetAmount = $membershipType === 'Gold' ? 21600.0 : 12000.0;
        $remainingBalance = $targetAmount - $paidTotal;

        if ($remainingBalance <= 0) {
            return $this->deleteUnpaidSchedule($memberId);
        }

        $schedule = $this->membershipScheduleDefinition($membershipType, $modeOfPayment);

        if ($schedule === null) {
            return false;
        }

        $this->db->begin_transaction();

        try {
            $deleteStatement = $this->db->prepare('DELETE FROM paymenttbl WHERE memberId = ? AND status = ?');

            if (!$deleteStatement) {
                throw new RuntimeException('Unable to prepare schedule delete.');
            }

            $unpaidStatus = 'unpaid';
            $deleteStatement->bind_param('is', $memberId, $unpaidStatus);
            $deleteStatement->execute();
            $deleteStatement->close();

            $insertStatement = $this->db->prepare(
                'INSERT INTO paymenttbl (employeeId, memberId, membershipId, dueDate, paymentDate, amount, status, orNumber)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );

            if (!$insertStatement) {
                throw new RuntimeException('Unable to prepare schedule insert.');
            }

            $dueDate = date('m/d/Y');
            $paymentDate = '';
            $status = 'unpaid';
            $orNumber = '0';
            $runningAmount = (float) $schedule['amount'];
            $installmentAmount = (float) $schedule['amount'];

            while ($runningAmount < $remainingBalance) {
                $dueDate = date('m/d/Y', strtotime('+1 month', strtotime($dueDate)));
                $amount = (string) $installmentAmount;

                $insertStatement->bind_param(
                    'iiisssss',
                    $employeeId,
                    $memberId,
                    $membershipId,
                    $dueDate,
                    $paymentDate,
                    $amount,
                    $status,
                    $orNumber
                );
                $insertStatement->execute();
                $runningAmount += $installmentAmount;
            }

            $remainderAmount = $runningAmount - $remainingBalance;
            $finalAmount = $remainderAmount !== 0.0 ? $remainderAmount : $installmentAmount;
            $dueDate = date('m/d/Y', strtotime('+1 month', strtotime($dueDate)));
            $amount = (string) $finalAmount;

            $insertStatement->bind_param(
                'iiisssss',
                $employeeId,
                $memberId,
                $membershipId,
                $dueDate,
                $paymentDate,
                $amount,
                $status,
                $orNumber
            );
            $insertStatement->execute();
            $insertStatement->close();

            $this->db->commit();

            return true;
        } catch (Throwable $exception) {
            $this->db->rollback();

            return false;
        }
    }

    public function findById(int $paymentId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM paymenttbl WHERE paymentId = ? LIMIT 1');

        if (!$statement) {
            return null;
        }

        $statement->bind_param('i', $paymentId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return $row ?: null;
    }

    public function quickMarkPaid(int $paymentId, string $payDate): bool
    {
        $statement = $this->db->prepare("UPDATE paymenttbl SET paymentDate = ?, status = 'paid' WHERE paymentId = ?");

        if (!$statement) {
            return false;
        }

        $statement->bind_param('si', $payDate, $paymentId);
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    public function updatePayment(int $paymentId, string $payDate, string $amount, string $orNumber, string $payAgent): bool
    {
        $statement = $this->db->prepare(
            "UPDATE paymenttbl
             SET paymentDate = ?, status = 'paid', amount = ?, orNumber = ?, payAgent = ?
             WHERE paymentId = ?"
        );

        if (!$statement) {
            return false;
        }

        $statement->bind_param('ssssi', $payDate, $amount, $orNumber, $payAgent, $paymentId);
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    public function findMembershipIdByMemberId(int $memberId): ?int
    {
        $statement = $this->db->prepare('SELECT membershipId FROM membershipdata WHERE memberId = ? LIMIT 1');

        if (!$statement) {
            return null;
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return isset($row['membershipId']) ? (int) $row['membershipId'] : null;
    }

    public function deletePayment(int $paymentId): bool
    {
        $statement = $this->db->prepare('DELETE FROM paymenttbl WHERE paymentId = ?');

        if (!$statement) {
            return false;
        }

        $statement->bind_param('i', $paymentId);
        $statement->execute();
        $success = $statement->affected_rows > 0;
        $statement->close();

        return $success;
    }

    public function processPayment(
        int $paymentId,
        string $payDate,
        string $amount,
        string $orNumber,
        string $payAgent,
        string $processedBy
    ): bool {
        $payment = $this->findById($paymentId);

        if (!$payment) {
            return false;
        }

        $employeeId = (int) $payment['employeeId'];
        $memberId = (int) $payment['memberId'];
        $salesSplit = $this->calculateSalesSplit($memberId, (float) $amount);
        $employeeRepository = new EmployeeRepository($this->db);
        $employeeName = $employeeRepository->findNameById($employeeId);
        $memberName = $this->memberNameById($memberId);

        $this->db->begin_transaction();

        try {
            $salesStatement = $this->db->prepare(
                'INSERT INTO salestbl (salestype, id, name, amount, paydate) VALUES (?, ?, ?, ?, ?)'
            );

            if (!$salesStatement) {
                throw new RuntimeException('Unable to prepare sales insert.');
            }

            $saleTypeAgent = 1;
            $saleTypeMember = 2;
            $agentAmount = $salesSplit['agent'];
            $memberAmount = $salesSplit['member'];

            $salesStatement->bind_param('iisds', $saleTypeAgent, $employeeId, $employeeName, $agentAmount, $payDate);
            $salesStatement->execute();

            $salesStatement->bind_param('iisds', $saleTypeMember, $memberId, $memberName, $memberAmount, $payDate);
            $salesStatement->execute();
            $salesStatement->close();

            $updateStatement = $this->db->prepare(
                "UPDATE paymenttbl
                 SET paymentDate = ?, status = 'paid', amount = ?, orNumber = ?, payAgent = ?, processedby = ?
                 WHERE paymentId = ?"
            );

            if (!$updateStatement) {
                throw new RuntimeException('Unable to prepare payment update.');
            }

            $updateStatement->bind_param('sssssi', $payDate, $amount, $orNumber, $payAgent, $processedBy, $paymentId);
            $updateStatement->execute();
            $updateStatement->close();

            $this->db->commit();

            return true;
        } catch (Throwable $exception) {
            $this->db->rollback();

            return false;
        }
    }

    private function calculateSalesSplit(int $memberId, float $amount): array
    {
        $statement = $this->db->prepare("SELECT COUNT(*) AS paidCount FROM paymenttbl WHERE memberId = ? AND status = 'paid'");

        if (!$statement) {
            return ['agent' => $amount * 0.5, 'member' => $amount * 0.5];
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        $paidCount = (int) ($row['paidCount'] ?? 0);

        if ($paidCount <= 12) {
            return [
                'agent' => $amount * 0.5,
                'member' => $amount * 0.5,
            ];
        }

        return [
            'agent' => $amount * 0.25,
            'member' => $amount * 0.75,
        ];
    }

    private function memberNameById(int $memberId): string
    {
        $statement = $this->db->prepare(
            "SELECT CONCAT_WS(' ', firstName, middleName, lastName) AS memberName
             FROM membertbl
             WHERE memberId = ?
             LIMIT 1"
        );

        if (!$statement) {
            return '';
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return $row['memberName'] ?? '';
    }

    private function resolveDueDates(?string $dateRange, ?string $setDueDate): array
    {
        if ($setDueDate !== null && $setDueDate !== '') {
            return [$setDueDate];
        }

        if ($dateRange === 'daily' || $dateRange === null || $dateRange === '') {
            return [date('m/d/Y')];
        }

        if ($dateRange === 'weekly') {
            $dates = [];

            for ($offset = 6; $offset >= 0; $offset--) {
                $dates[] = date('m/d/Y', strtotime('-' . $offset . ' day'));
            }

            return $dates;
        }

        if ($dateRange === 'monthly') {
            return $this->matchingDueDates(sprintf('/^%s\/\d{2}\/%s$/', date('m'), date('Y')));
        }

        if ($dateRange === 'yearly') {
            return $this->matchingDueDates(sprintf('/^\d{2}\/\d{2}\/%s$/', date('Y')));
        }

        return [date('m/d/Y')];
    }

    private function resolvePaymentDates(?string $dateRange): array
    {
        if ($dateRange === 'daily' || $dateRange === null || $dateRange === '') {
            return [date('m/d/Y')];
        }

        if ($dateRange === 'weekly') {
            $dates = [];

            for ($offset = 6; $offset >= 0; $offset--) {
                $dates[] = date('m/d/Y', strtotime('-' . $offset . ' day'));
            }

            return $dates;
        }

        if ($dateRange === 'monthly') {
            return $this->matchingPaymentDates(sprintf('/^%s\/\d{2}\/%s$/', date('m'), date('Y')));
        }

        if ($dateRange === 'yearly') {
            return $this->matchingPaymentDates(sprintf('/^\d{2}\/\d{2}\/%s$/', date('Y')));
        }

        return [date('m/d/Y')];
    }

    private function listPaymentsByPaymentDates(array $dates): array
    {
        $placeholders = implode(', ', array_fill(0, count($dates), '?'));
        $types = str_repeat('s', count($dates));
        $sql = "
            SELECT
                p.paymentId,
                p.memberId,
                p.employeeId,
                p.dueDate,
                p.paymentDate,
                p.orNumber,
                p.amount,
                p.processedby,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                e.fullName AS employeeName
            FROM paymenttbl p
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            LEFT JOIN employeetbl e ON e.employeeId = p.employeeId
            WHERE p.status = 'paid' AND p.paymentDate IN ({$placeholders})
            ORDER BY STR_TO_DATE(p.paymentDate, '%m/%d/%Y') DESC, p.paymentId DESC
        ";

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $dates);
        $statement->execute();
        $result = $statement->get_result();
        $payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $payments;
    }

    private function listUnpaidAccountsByDueDates(array $dates): array
    {
        $placeholders = implode(', ', array_fill(0, count($dates), '?'));
        $types = str_repeat('s', count($dates));
        $sql = "
            SELECT
                p.paymentId,
                p.memberId,
                p.membershipId,
                p.dueDate,
                p.amount,
                p.status,
                CONCAT_WS(' ', m.firstName, m.middleName, m.lastName) AS memberName,
                COALESCE(paidTotals.paidAmount, 0) AS paidAmount,
                COALESCE(paidTotals.paidCount, 0) AS paidCount
            FROM paymenttbl p
            LEFT JOIN membertbl m ON m.memberId = p.memberId
            LEFT JOIN (
                SELECT memberId, SUM(amount) AS paidAmount, COUNT(*) AS paidCount
                FROM paymenttbl
                WHERE status = 'paid'
                GROUP BY memberId
            ) AS paidTotals ON paidTotals.memberId = p.memberId
            WHERE p.status = 'unpaid' AND p.dueDate IN ({$placeholders})
            ORDER BY STR_TO_DATE(p.dueDate, '%m/%d/%Y') ASC, p.memberId ASC, p.paymentId ASC
        ";

        $statement = $this->db->prepare($sql);

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $dates);
        $statement->execute();
        $result = $statement->get_result();
        $payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $payments;
    }

    private function matchingPaymentDates(string $pattern): array
    {
        $result = $this->db->query('SELECT DISTINCT paymentDate FROM paymenttbl WHERE paymentDate IS NOT NULL AND paymentDate <> ""');

        if (!$result) {
            return [];
        }

        $dates = [];

        while ($row = $result->fetch_assoc()) {
            $paymentDate = (string) ($row['paymentDate'] ?? '');

            if ($paymentDate !== '' && preg_match($pattern, $paymentDate) === 1) {
                $dates[] = $paymentDate;
            }
        }

        usort($dates, static function (string $left, string $right): int {
            $leftTimestamp = strtotime($left) ?: 0;
            $rightTimestamp = strtotime($right) ?: 0;

            return $leftTimestamp <=> $rightTimestamp;
        });

        return $dates;
    }

    private function paidCountsForMembers(array $memberIds): array
    {
        $memberIds = array_values(array_unique(array_filter(
            array_map('intval', $memberIds),
            static fn (int $memberId): bool => $memberId > 0
        )));

        if ($memberIds === []) {
            return [];
        }

        $counts = [];

        foreach (array_chunk($memberIds, 500) as $memberIdChunk) {
            $placeholders = implode(', ', array_fill(0, count($memberIdChunk), '?'));
            $statement = $this->db->prepare(
                "SELECT memberId, COUNT(*) AS paidCount
                 FROM paymenttbl
                 WHERE status = 'paid' AND memberId IN ({$placeholders})
                 GROUP BY memberId"
            );

            if (!$statement) {
                throw new RuntimeException('Unable to prepare paid payment counts.');
            }

            bindStatementParams($statement, str_repeat('i', count($memberIdChunk)), $memberIdChunk);

            if (!$statement->execute()) {
                $statement->close();
                throw new RuntimeException('Unable to load paid payment counts.');
            }

            $result = $statement->get_result();

            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $counts[(int) $row['memberId']] = (int) $row['paidCount'];
                }
            }

            $statement->close();
        }

        return $counts;
    }

    private function paidCountForMember(int $memberId): int
    {
        $statement = $this->db->prepare("SELECT COUNT(*) AS paidCount FROM paymenttbl WHERE memberId = ? AND status = 'paid'");

        if (!$statement) {
            return 0;
        }

        $statement->bind_param('i', $memberId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return (int) ($row['paidCount'] ?? 0);
    }

    private function membershipScheduleDefinition(string $membershipType, string $modeOfPayment): ?array
    {
        $map = [
            'Monthly' => [
                'Gold' => ['amount' => 360, 'count' => 60, 'months' => 1],
                'Silver' => ['amount' => 200, 'count' => 60, 'months' => 1],
            ],
            'Quarterly' => [
                'Gold' => ['amount' => 1080, 'count' => 20, 'months' => 3],
                'Silver' => ['amount' => 600, 'count' => 20, 'months' => 3],
            ],
            'Semi Annual' => [
                'Gold' => ['amount' => 2160, 'count' => 10, 'months' => 6],
                'Silver' => ['amount' => 1200, 'count' => 10, 'months' => 6],
            ],
            'Annual' => [
                'Gold' => ['amount' => 4320, 'count' => 5, 'months' => 12],
                'Silver' => ['amount' => 2400, 'count' => 5, 'months' => 12],
            ],
        ];

        return $map[$modeOfPayment][$membershipType] ?? null;
    }

    private function calculateRecalculationAmounts(
        int $contractTotal,
        int $paidAmount,
        int $pastDueAmount,
        int $installmentAmount
    ): array {
        $remainingBalance = max(0, $contractTotal - $paidAmount);
        $pastDueAmount = min($remainingBalance, max(0, $pastDueAmount));

        // The amount due now is the new scheme installment amount,
        // not including the past due amount which will be handled separately
        $amountDueNow = min($remainingBalance, $installmentAmount);

        return [
            'remainingBalance' => $remainingBalance,
            'pastDueAmount' => $pastDueAmount,
            'amountDueNow' => $amountDueNow,
        ];
    }

    private function addMonthsToDate(string $date, int $months): string
    {
        $baseDate = DateTimeImmutable::createFromFormat('!m/d/Y', $date);

        if (!$baseDate instanceof DateTimeImmutable) {
            throw new RuntimeException('Unable to calculate an installment date.');
        }

        $dayOfMonth = (int) $baseDate->format('d');
        $targetMonth = $baseDate->modify('first day of this month')->modify('+' . $months . ' months');
        $lastDayOfMonth = (int) $targetMonth->format('t');

        return $targetMonth
            ->setDate((int) $targetMonth->format('Y'), (int) $targetMonth->format('m'), min($dayOfMonth, $lastDayOfMonth))
            ->format('m/d/Y');
    }

    private function paidAmountForMember(int $memberId): float
    {
        $statement = $this->db->prepare('SELECT COALESCE(SUM(amount), 0) AS totalAmount FROM paymenttbl WHERE memberId = ? AND status = ?');

        if (!$statement) {
            return 0.0;
        }

        $paidStatus = 'paid';
        $statement->bind_param('is', $memberId, $paidStatus);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return (float) ($row['totalAmount'] ?? 0);
    }

    private function deleteUnpaidSchedule(int $memberId): bool
    {
        $statement = $this->db->prepare('DELETE FROM paymenttbl WHERE memberId = ? AND status = ?');

        if (!$statement) {
            return false;
        }

        $unpaidStatus = 'unpaid';
        $statement->bind_param('is', $memberId, $unpaidStatus);
        $statement->execute();
        $success = $statement->affected_rows >= 0;
        $statement->close();

        return $success;
    }

    private function matchingDueDates(string $pattern): array
    {
        $result = $this->db->query('SELECT DISTINCT dueDate FROM paymenttbl WHERE dueDate IS NOT NULL AND dueDate <> ""');

        if (!$result) {
            return [];
        }

        $dates = [];

        while ($row = $result->fetch_assoc()) {
            $dueDate = (string) ($row['dueDate'] ?? '');

            if ($dueDate !== '' && preg_match($pattern, $dueDate) === 1) {
                $dates[] = $dueDate;
            }
        }

        usort($dates, static function (string $left, string $right): int {
            $leftTimestamp = strtotime($left) ?: 0;
            $rightTimestamp = strtotime($right) ?: 0;

            return $leftTimestamp <=> $rightTimestamp;
        });

        return $dates;
    }

    private function monthsLateFromDueDate(string $dueDate): int
    {
        $dueTimestamp = strtotime($dueDate);

        if ($dueTimestamp === false) {
            return 0;
        }

        $current = new DateTimeImmutable(date('Y-m-01'));
        $due = DateTimeImmutable::createFromFormat('m/d/Y', $dueDate);

        if (!$due instanceof DateTimeImmutable) {
            return 0;
        }

        $dueMonth = $due->modify('first day of this month');

        if ($dueMonth >= $current) {
            return 0;
        }

        $interval = $dueMonth->diff($current);

        return max(0, ($interval->y * 12) + $interval->m);
    }

}

final class ReportRepository
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function listSalesEntries(?string $dateRange = null, ?int $salesType = null): array
    {
        $query = [
            'SELECT salesId, salestype, id, name, amount, paydate',
            'FROM salestbl',
            'WHERE 1 = 1',
        ];

        $types = '';
        $params = [];

        if ($salesType !== null) {
            $query[] = 'AND salestype = ?';
            $types .= 'i';
            $params[] = $salesType;
        }

        $this->appendDateFilter($query, $types, $params, 'paydate', $dateRange);
        $query[] = "ORDER BY STR_TO_DATE(paydate, '%m/%d/%Y') DESC, salesId DESC";

        $statement = $this->db->prepare(implode(' ', $query));

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $params);

        $statement->execute();
        $result = $statement->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $rows;
    }

    public function listSystemLogs(?string $dateRange = null): array
    {
        $query = [
            'SELECT logId, name, time, date, action',
            'FROM systemlog',
            'WHERE 1 = 1',
        ];

        $types = '';
        $params = [];

        $this->appendDateFilter($query, $types, $params, 'date', $dateRange);
        $query[] = "ORDER BY STR_TO_DATE(date, '%m/%d/%Y') DESC, time DESC, logId DESC";

        $statement = $this->db->prepare(implode(' ', $query));

        if (!$statement) {
            return [];
        }

        bindStatementParams($statement, $types, $params);

        $statement->execute();
        $result = $statement->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $statement->close();

        return $rows;
    }

    private function appendDateFilter(array &$query, string &$types, array &$params, string $column, ?string $dateRange): void
    {
        $range = $dateRange ?: 'daily';

        if ($range === 'all') {
            return;
        }

        if ($range === 'weekly') {
            $dates = [];

            for ($offset = 6; $offset >= 0; $offset--) {
                $dates[] = date('m/d/Y', strtotime('-' . $offset . ' day'));
            }

            $placeholders = implode(', ', array_fill(0, count($dates), '?'));
            $query[] = "AND {$column} IN ({$placeholders})";
            $types .= str_repeat('s', count($dates));
            $params = array_merge($params, $dates);

            return;
        }

        if ($range === 'monthly') {
            $query[] = "AND {$column} LIKE ?";
            $types .= 's';
            $params[] = date('m') . '/%/' . date('Y');

            return;
        }

        if ($range === 'yearly') {
            $query[] = "AND {$column} LIKE ?";
            $types .= 's';
            $params[] = '%/' . date('Y');

            return;
        }

        $query[] = "AND {$column} = ?";
        $types .= 's';
        $params[] = date('m/d/Y');
    }
}

final class SystemLogRepository
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function logAction(string $name, string $action, ?string $date = null, ?string $time = null): bool
    {
        $statement = $this->db->prepare(
            'INSERT INTO systemlog (date, time, name, action) VALUES (?, ?, ?, ?)'
        );

        if (!$statement) {
            return false;
        }

        $logDate = $date ?: date('m/d/Y');
        $logTime = $time ?: date('H:i:s');
        $statement->bind_param('ssss', $logDate, $logTime, $name, $action);
        $statement->execute();
        $success = $statement->affected_rows > 0;
        $statement->close();

        return $success;
    }
}

final class DashboardRepository
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function dueTodayCount(string $dueDate): int
    {
        $statement = $this->db->prepare(
            "SELECT COUNT(*) AS total FROM paymenttbl WHERE status = 'unpaid' AND dueDate = ?"
        );

        if (!$statement) {
            return 0;
        }

        $statement->bind_param('s', $dueDate);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $statement->close();

        return (int) ($row['total'] ?? 0);
    }

    public function registrationCount(): int
    {
        $result = $this->db->query('SELECT COUNT(*) AS total FROM membertbl');
        $row = $result ? $result->fetch_assoc() : null;

        return (int) ($row['total'] ?? 0);
    }

    public function listAvailableYears(): array
    {
        $years = [];
        $queries = [
            'SELECT DISTINCT RIGHT(applicationDate, 4) AS yearValue FROM membershipdata WHERE applicationDate IS NOT NULL AND applicationDate <> ""',
            'SELECT DISTINCT RIGHT(paymentDate, 4) AS yearValue FROM paymenttbl WHERE paymentDate IS NOT NULL AND paymentDate <> ""',
            'SELECT DISTINCT RIGHT(dueDate, 4) AS yearValue FROM paymenttbl WHERE dueDate IS NOT NULL AND dueDate <> ""',
        ];

        foreach ($queries as $query) {
            $result = $this->db->query($query);

            if (!$result) {
                continue;
            }

            while ($row = $result->fetch_assoc()) {
                $year = (string) ($row['yearValue'] ?? '');

                if (preg_match('/^\d{4}$/', $year) === 1) {
                    $years[$year] = (int) $year;
                }
            }
        }

        if ($years === []) {
            $years[(string) date('Y')] = (int) date('Y');
        }

        rsort($years, SORT_NUMERIC);

        return array_values(array_unique($years));
    }

    public function monthlyOverview(int $year, string $today): array
    {
        $overview = [
            'registrations' => array_fill(1, 12, 0),
            'payments' => array_fill(1, 12, 0),
            'latePayments' => array_fill(1, 12, 0),
        ];

        $registrations = $this->db->prepare(
            "SELECT
                CAST(LEFT(applicationDate, 2) AS UNSIGNED) AS monthNumber,
                COUNT(DISTINCT memberId) AS total
             FROM membershipdata
             WHERE RIGHT(applicationDate, 4) = ?
             GROUP BY CAST(LEFT(applicationDate, 2) AS UNSIGNED)"
        );

        if ($registrations) {
            $yearString = (string) $year;
            $registrations->bind_param('s', $yearString);
            $registrations->execute();
            $result = $registrations->get_result();

            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $month = (int) ($row['monthNumber'] ?? 0);

                    if ($month >= 1 && $month <= 12) {
                        $overview['registrations'][$month] = (int) ($row['total'] ?? 0);
                    }
                }
            }

            $registrations->close();
        }

        $payments = $this->db->prepare(
            "SELECT
                CAST(LEFT(paymentDate, 2) AS UNSIGNED) AS monthNumber,
                COUNT(*) AS total
             FROM paymenttbl
             WHERE status = 'paid'
               AND RIGHT(paymentDate, 4) = ?
             GROUP BY CAST(LEFT(paymentDate, 2) AS UNSIGNED)"
        );

        if ($payments) {
            $yearString = (string) $year;
            $payments->bind_param('s', $yearString);
            $payments->execute();
            $result = $payments->get_result();

            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $month = (int) ($row['monthNumber'] ?? 0);

                    if ($month >= 1 && $month <= 12) {
                        $overview['payments'][$month] = (int) ($row['total'] ?? 0);
                    }
                }
            }

            $payments->close();
        }

        $latePayments = $this->db->prepare(
            "SELECT
                CAST(LEFT(dueDate, 2) AS UNSIGNED) AS monthNumber,
                COUNT(*) AS total
             FROM paymenttbl
             WHERE status = 'unpaid'
               AND RIGHT(dueDate, 4) = ?
               AND STR_TO_DATE(dueDate, '%m/%d/%Y') < STR_TO_DATE(?, '%m/%d/%Y')
             GROUP BY CAST(LEFT(dueDate, 2) AS UNSIGNED)"
        );

        if ($latePayments) {
            $yearString = (string) $year;
            $latePayments->bind_param('ss', $yearString, $today);
            $latePayments->execute();
            $result = $latePayments->get_result();

            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $month = (int) ($row['monthNumber'] ?? 0);

                    if ($month >= 1 && $month <= 12) {
                        $overview['latePayments'][$month] = (int) ($row['total'] ?? 0);
                    }
                }
            }

            $latePayments->close();
        }

        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'registrations' => array_values($overview['registrations']),
            'payments' => array_values($overview['payments']),
            'latePayments' => array_values($overview['latePayments']),
        ];
    }

    public function currentMonthCollectiblesQuota(string $today): array
    {
        $month = date('m', strtotime($today) ?: time());
        $year = date('Y', strtotime($today) ?: time());
        $monthPattern = sprintf('%s/%%/%s', $month, $year);

        $target = 0.0;
        $collected = 0.0;

        $targetStatement = $this->db->prepare(
            "SELECT COALESCE(SUM(amount), 0) AS total
             FROM paymenttbl
             WHERE dueDate LIKE ?"
        );

        if ($targetStatement) {
            $targetStatement->bind_param('s', $monthPattern);
            $targetStatement->execute();
            $result = $targetStatement->get_result();
            $row = $result ? $result->fetch_assoc() : null;
            $target = (float) ($row['total'] ?? 0);
            $targetStatement->close();
        }

        $collectedStatement = $this->db->prepare(
            "SELECT COALESCE(SUM(amount), 0) AS total
             FROM paymenttbl
             WHERE status = 'paid'
               AND dueDate LIKE ?"
        );

        if ($collectedStatement) {
            $collectedStatement->bind_param('s', $monthPattern);
            $collectedStatement->execute();
            $result = $collectedStatement->get_result();
            $row = $result ? $result->fetch_assoc() : null;
            $collected = (float) ($row['total'] ?? 0);
            $collectedStatement->close();
        }

        $remaining = max($target - $collected, 0.0);
        $percentage = $target > 0 ? min(($collected / $target) * 100, 100) : 0.0;

        return [
            'monthLabel' => date('F Y', strtotime($today) ?: time()),
            'target' => round($target, 2),
            'collected' => round($collected, 2),
            'remaining' => round($remaining, 2),
            'percentage' => round($percentage, 1),
        ];
    }
}
