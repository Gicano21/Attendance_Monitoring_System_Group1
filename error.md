Call to private method App\Controllers\PortalController::authenticatedRole() from scope App\Controllers\AdminDeletedRecords
APPPATH/Controllers/AdminDeletedRecords.php at line 53

46             return redirect()->to('myadmin/deleted-records');
47         }
48         return $this->overview($resource);
49     }
50 
51     private function overview(?string $selectedResource)
52     {
53         if ($this->authenticatedRole() !== 'admin') {
54             return redirect()->to('/');
55         }
56 
57         $db = db_connect();
58         $counts = [];
59         $rows = [];
60         foreach (self::RESOURCES as $resource => $config) {