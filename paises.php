<?php

	require_once './excel/Classes/PHPExcel.php';
	require_once './spout/src/Spout/Autoloader/autoload.php';
	use Box\Spout\Writer\WriterFactory;
	use Box\Spout\Common\Type;
		
	$pais = 'G';
	$pais = $_POST["pais"]; 
	echo $pais;
	$conexion = mysqli_connect('10.233.59.38','Claro','R$9v4@p!X2','live');
	
	// Generar timestamp con fecha y hora
	$timestamp = date("dmY_His");

	if($pais=='GT1')
	{
		$writer = WriterFactory::create(Type::CSV); 
		$writer->openToBrowser("Internet_GT_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value1,
					 cpeid,
					 cid,
					 cid2,
					 value2,
					 statusService,
					 realStatusOfService,
					 realStatusDetails,
					 servicetype
				  FROM AXServiceTable
				  WHERE serviceType='Internet' AND cpeid IN(SELECT cpeid FROM CPEManager_CPEs WHERE cid='GT')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  			
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));	    	
		    }
		}

		$writer->close();
		$conexion->close();

		$pais = 'G';
	}

	if($pais=='GT2')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Voice_GT_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value1,
					 cpeid,
					 cid,
					 cid2,
					 value2,
					 statusService,
					 realStatusOfService,
					 realStatusDetails,
					 servicetype
				  FROM AXServiceTable
				  WHERE serviceType='Voice' AND cpeid IN(SELECT cpeid FROM CPEManager_CPEs WHERE cid='GT')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}	

	if($pais=='GT3')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("StaticIP_GT_".$timestamp.".csv"); 

		$writer->addRow(array('value3','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value3, 
						 cpeid, 
						 cid, 
						 cid2, 
						 value2, 
						 statusService, 
						 realStatusOfService, 
						 realStatusDetails, 
						 servicetype 
				  FROM AXServiceTable
				  WHERE serviceType = 'StaticIP' and cpeid IN (SELECT cpeid FROM CPEManager_CPEs where cid = 'GT')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value3'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}			

	if($pais=='GT4')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Internet_V2_GT_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype','path'));

		$query = "SELECT a.value1,
						 a.cpeid, 
						 a.cid, 
						 a.cid2, 
						 a.value2, 
						 a.statusService,
						 a.realStatusOfService,
						 a.realStatusDetails,
						 a.servicetype,
						 b.path 
				  FROM AXServiceTable a 
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid
				  WHERE serviceType = 'Internet' 
				  AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'GT')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype'],$data['path']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='GT5')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("ValoresPendientes_GT_".$timestamp.".csv"); 

		$writer->addRow(array('value1','value1pending','cpeid','cid','cid2','value2','servicetype','statusService','path'));

		$query = "SELECT a.value1, a.value1pending, a.cpeid, a.cid, a.cid2, a.value2, a.servicetype, a.statusService, b.path
				  FROM AXServiceTable a 
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid 
				  WHERE a.serviceType = 'Internet' AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'GT')
				    AND a.value1pending IS NOT NULL AND a.value1 IS NOT NULL";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['value1pending'],$data['cpeid'],$data['cid'],
									  $data['cid2'],$data['value2'],$data['servicetype'],$data['statusService'],
									  $data['path']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='GT6')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("AxsrvInetHfcGT_".$timestamp.".csv"); 

		$writer->addRow(array('pais','marca','modelo','firmware','mac_cm','cm_ip','cliente','virtual','velocidad','capa','seguridad','srvstat','srvrealstat'));

		$query = "SELECT cpe.cid pais, SUBSTR(TRIM(cpe.version),1,INSTR(cpe.version,'_')-1) firmware, 
						 cpe.ip cm_ip, cpe.cpeid mac_cm, srv.cid2 cliente, srv.cid no_virtual, 
						 srv.value1 velocidad, srv.value2 capa, srv.value3 seguridad, srv.statusService, 
						 srv.realStatusOfService, cpe.props 
				  FROM CPEManager_CPEs cpe 
				  LEFT JOIN AXServiceTable srv ON cpe.cpeid = srv.cpeid 
				  WHERE srv.serviceType = 'Internet' AND cpe.cid = 'GT'";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['pais'],$data['marca'],$data['modelo'],$data['firmware'],
									  $data['mac_cm'],$data['cm_ip'],$data['cliente'],$data['virtual'],
									  $data['velocidad'],$data['capa'],$data['seguridad'],
									  $data['srvstat'],$data['srvrealstat']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='SV1')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Internet_SV_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value1,
					 cpeid,
					 cid,
					 cid2,
					 value2,
					 statusService,
					 realStatusOfService,
					 realStatusDetails,
					 servicetype
				  FROM AXServiceTable
				  WHERE serviceType='Internet' AND cpeid IN(SELECT cpeid FROM CPEManager_CPEs WHERE cid='SV')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='SV2')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Voice_SV_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value1,
					 cpeid,
					 cid,
					 cid2,
					 value2,
					 statusService,
					 realStatusOfService,
					 realStatusDetails,
					 servicetype
				  FROM AXServiceTable
				  WHERE serviceType='Voice' AND cpeid IN(SELECT cpeid FROM CPEManager_CPEs WHERE cid='SV')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}	

	if($pais=='SV3')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("StaticIP_SV_".$timestamp.".csv"); 

		$writer->addRow(array('value3','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value3, 
						 cpeid, 
						 cid, 
						 cid2, 
						 value2, 
						 statusService, 
						 realStatusOfService, 
						 realStatusDetails, 
						 servicetype 
				  FROM AXServiceTable
				  WHERE serviceType = 'StaticIP' and cpeid IN (SELECT cpeid FROM CPEManager_CPEs where cid = 'SV')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value3'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}	

	if($pais=='SV4')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Internet_V2_SV_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype','path'));

		$query = "SELECT a.value1,
						 a.cpeid, 
						 a.cid, 
						 a.cid2, 
						 a.value2, 
						 a.statusService,
						 a.realStatusOfService,
						 a.realStatusDetails,
						 a.servicetype,
						 b.path 
				  FROM AXServiceTable a 
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid
				  WHERE serviceType = 'Internet' 
				  AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'SV')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype'],$data['path']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='SV5')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("ValoresPendientes_SV_".$timestamp.".csv"); 

		$writer->addRow(array('value1','value1pending','cpeid','cid','cid2','value2','servicetype','statusService','path'));

		$query = "SELECT a.value1, a.value1pending, a.cpeid, a.cid, a.cid2, a.value2, a.servicetype, a.statusService, b.path
				  FROM AXServiceTable a 
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid 
				  WHERE a.serviceType = 'Internet' AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'SV')
				    AND a.value1pending IS NOT NULL AND a.value1 IS NOT NULL";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['value1pending'],$data['cpeid'],$data['cid'],
									  $data['cid2'],$data['value2'],$data['servicetype'],$data['statusService'],
									  $data['path']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='SV6')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("ReporteFirmwareSV_".$timestamp.".csv"); 

		$writer->addRow(array('pais','marca','modelo','firmware','mac_cm','cm_ip','cliente','virtual','velocidad','capa','seguridad','srvstat','srvrealstat'));

		$query = "SELECT cpe.cid pais, SUBSTR(TRIM(cpe.version),1,INSTR(cpe.version,'_')-1) firmware, 
						 cpe.ip cm_ip, cpe.cpeid mac_cm, srv.cid2 cliente, srv.cid no_virtual, 
						 srv.value1 velocidad, srv.value2 capa, srv.value3 seguridad, srv.statusService, 
						 srv.realStatusOfService, cpe.props 
				  FROM CPEManager_CPEs cpe 
				  LEFT JOIN AXServiceTable srv ON cpe.cpeid = srv.cpeid 
				  WHERE srv.serviceType = 'Internet' AND cpe.cid = 'SV'";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['pais'],$data['marca'],$data['modelo'],$data['firmware'],
									  $data['mac_cm'],$data['cm_ip'],$data['cliente'],$data['virtual'],
									  $data['velocidad'],$data['capa'],$data['seguridad'],
									  $data['srvstat'],$data['srvrealstat']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='HN1')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Internet_HN_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT a.value1, a.cpeid, a.cid, a.cid2, a.value2, a.statusService, a.realStatusOfService, a.realStatusDetails, a.servicetype 
				  FROM AXServiceTable a 	
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid		
				  WHERE serviceType = 'Internet' 	
				  AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'HN')
				    AND a.value1 IS NOT NULL AND a.cpeid IS NOT NULL AND a.cid IS NOT NULL 
				    AND a.cid2 IS NOT NULL AND a.value2 IS NOT NULL AND a.statusService IS NOT NULL 
				    AND a.realStatusOfService IS NOT NULL AND a.realStatusDetails IS NOT NULL 
				    AND a.servicetype IS NOT NULL AND b.path IS NOT NULL";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='HN2')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Voice_HN_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value1, cpeid, cid, cid2, value2, statusService, realStatusOfService, realStatusDetails, servicetype
				  FROM AXServiceTable 
				  WHERE serviceType='Voice' 
				    AND cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid='HN') 
				    AND value1 IS NOT NULL AND cpeid IS NOT NULL AND cid IS NOT NULL
				    AND cid2 IS NOT NULL AND value2 IS NOT NULL AND statusService IS NOT NULL
				    AND realStatusOfService IS NOT NULL AND realStatusDetails IS NOT NULL
				    AND servicetype IS NOT NULL";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='HN3')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("StaticIP_HN_".$timestamp.".csv"); 

		$writer->addRow(array('value3','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value3, cpeid, cid, cid2, value2, statusService, realStatusOfService, realStatusDetails, servicetype
				  FROM AXServiceTable 
				  WHERE serviceType = 'StaticIP'
				    AND cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'HN')
				    AND value3 IS NOT NULL AND cpeid IS NOT NULL
				    AND cid IS NOT NULL AND cid2 IS NOT NULL 
				    AND value2 IS NOT NULL AND statusService IS NOT NULL
				    AND realStatusOfService IS NOT NULL AND realStatusDetails IS NOT NULL 
				    AND servicetype IS NOT NULL";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value3'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}	

	if($pais=='HN4')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Internet_V2_HN_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype','path'));

		$query = "SELECT a.value1, a.cpeid, a.cid, a.cid2, a.value2, a.statusService, a.realStatusOfService, a.realStatusDetails, a.servicetype, b.path 
				  FROM AXServiceTable a 	
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid		
				  WHERE serviceType = 'Internet' 	
				    AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'HN')
				    AND a.value1 IS NOT NULL AND a.cpeid IS NOT NULL AND a.cid IS NOT NULL 
				    AND a.cid2 IS NOT NULL AND a.value2 IS NOT NULL AND a.statusService IS NOT NULL 
				    AND a.realStatusOfService IS NOT NULL AND a.realStatusDetails IS NOT NULL 
				    AND a.servicetype IS NOT NULL AND b.path IS NOT NULL";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype'],$data['path']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='HN5')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("ValoresPendientes_HN_".$timestamp.".csv"); 

		$writer->addRow(array('value1','value1pending','cpeid','cid','cid2','value2','servicetype','statusService','path'));

		$query = "SELECT a.value1, a.value1pending, a.cpeid, a.cid, a.cid2, a.value2, a.servicetype, a.statusService, b.path
				  FROM AXServiceTable a 
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid 
				  WHERE a.serviceType = 'Internet' AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'HN')
				    AND a.value1pending IS NOT NULL AND a.value1 IS NOT NULL";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['value1pending'],$data['cpeid'],$data['cid'],
									  $data['cid2'],$data['value2'],$data['servicetype'],$data['statusService'],
									  $data['path']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='NI1')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Internet_NI_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value1,
					 cpeid,
					 cid,
					 cid2,
					 value2,
					 statusService,
					 realStatusOfService,
					 realStatusDetails,
					 servicetype
				  FROM AXServiceTable
				  WHERE serviceType='Internet' AND cpeid IN(SELECT cpeid FROM CPEManager_CPEs WHERE cid='NI')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='NI2')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Voice_NI_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value1,
					 cpeid,
					 cid,
					 cid2,
					 value2,
					 statusService,
					 realStatusOfService,
					 realStatusDetails,
					 servicetype
				  FROM AXServiceTable
				  WHERE serviceType='Voice' AND cpeid IN(SELECT cpeid FROM CPEManager_CPEs WHERE cid='NI')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}						

	if($pais=='NI3')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("StaticIP_NI_".$timestamp.".csv"); 

		$writer->addRow(array('value3','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype'));

		$query = "SELECT value3, 
						 cpeid, 
						 cid, 
						 cid2, 
						 value2, 
						 statusService, 
						 realStatusOfService, 
						 realStatusDetails, 
						 servicetype 
				  FROM AXServiceTable
				  WHERE serviceType = 'StaticIP' and cpeid IN (SELECT cpeid FROM CPEManager_CPEs where cid = 'NI')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value3'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}	

	if($pais=='NI4')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("Internet_V2_NI_".$timestamp.".csv"); 

		$writer->addRow(array('value1','cpeid','cid','cid2','value2','statusService','realStatusOfService','realStatusDetails','servicetype','path'));

		$query = "SELECT a.value1,
						 a.cpeid, 
						 a.cid, 
						 a.cid2, 
						 a.value2, 
						 a.statusService,
						 a.realStatusOfService,
						 a.realStatusDetails,
						 a.servicetype,
						 b.path 
				  FROM AXServiceTable a 
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid
				  WHERE serviceType = 'Internet' 
				  AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'NI')";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['cpeid'],$data['cid'],$data['cid2'],
									  $data['value2'],$data['statusService'],$data['realStatusOfService'],
									  $data['realStatusDetails'],$data['servicetype'],$data['path']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

	if($pais=='NI5')
	{
		$writer = WriterFactory::create(Type::CSV); 

		$writer->openToBrowser("ValoresPendientes_NI_".$timestamp.".csv"); 

		$writer->addRow(array('value1','value1pending','cpeid','cid','cid2','value2','servicetype','statusService','path'));

		$query = "SELECT a.value1, a.value1pending, a.cpeid, a.cid, a.cid2, a.value2, a.servicetype, a.statusService, b.path
				  FROM AXServiceTable a 
				  JOIN CPEManager_CPEs b ON a.cpeid = b.cpeid 
				  WHERE a.serviceType = 'Internet' AND a.cpeid IN (SELECT cpeid FROM CPEManager_CPEs WHERE cid = 'NI')
				    AND a.value1pending IS NOT NULL AND a.value1 IS NOT NULL";

 		$resultado = $conexion->prepare($query);
        $resultado->execute();
		$result = $resultado->get_result();  
		$x = 2;
		if($result->num_rows > 0) 
		{     
		    while ($data = $result->fetch_assoc()) 
		    {
				$writer->addRow(array($data['value1'],$data['value1pending'],$data['cpeid'],$data['cid'],
									  $data['cid2'],$data['value2'],$data['servicetype'],$data['statusService'],
									  $data['path']));			    	
				$x = $x + 1;
		    }
		}

		$writer->close();
		$conexion->close();
		$pais = 'G';
	}

?>
