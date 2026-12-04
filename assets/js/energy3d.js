/**
 * Helios 3D — Interactive Three.js WebGL Smart City & Clean Energy Physics Engine
 */
(function () {
  "use strict";

  const mount = document.getElementById("energy3dCanvas");
  if (!mount || typeof THREE === "undefined") return;

  const isAr = window.APP_LANG === "ar";

  // 1. Scene, Camera, Renderer
  const scene = new THREE.Scene();
  scene.background = new THREE.Color("#091622");
  scene.fog = new THREE.FogExp2("#091622", 0.032);

  const width = mount.clientWidth || 840;
  const height = mount.clientHeight || 580;

  const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
  camera.position.set(6.2, 4.8, 6.8);

  const renderer = new THREE.WebGLRenderer({ antialias: true });
  renderer.setSize(width, height);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  mount.appendChild(renderer.domElement);

  const controls = new THREE.OrbitControls(camera, renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = 0.06;
  controls.maxPolarAngle = Math.PI / 2 - 0.05;
  controls.minDistance = 3.5;
  controls.maxDistance = 14;

  // 2. Smart City Terrain & Architectural District Blocks
  const terrainMesh = new THREE.Mesh(
    new THREE.BoxGeometry(8.5, 0.25, 7.5),
    new THREE.MeshStandardMaterial({ color: "#12263a", roughness: 0.75, metalness: 0.1 })
  );
  terrainMesh.position.y = -0.125;
  terrainMesh.receiveShadow = true;
  scene.add(terrainMesh);

  const gridHelper = new THREE.GridHelper(8.4, 20, 0x38bdf8, 0x1e3a5f);
  gridHelper.position.y = 0.01;
  scene.add(gridHelper);

  // Smart City Skyline Towers along the southern edge
  const cityMat = new THREE.MeshStandardMaterial({ color: "#1e3a5f", roughness: 0.35, metalness: 0.6 });
  const winGlowMat = new THREE.MeshBasicMaterial({ color: "#38bdf8" });
  const cityCoords = [
    [-2.8, 2.7, 0.7, 1.4],
    [-1.9, 2.8, 0.65, 1.9],
    [-1.0, 2.75, 0.7, 1.2],
    [1.1,  2.75, 0.7, 1.6],
    [2.0,  2.8, 0.65, 2.1],
    [2.8,  2.7, 0.7, 1.3]
  ];
  cityCoords.forEach(([bx, bz, bw, bh]) => {
    const bldg = new THREE.Mesh(new THREE.BoxGeometry(bw, bh, bw), cityMat);
    bldg.position.set(bx, bh / 2, bz);
    bldg.castShadow = true;
    bldg.receiveShadow = true;
    scene.add(bldg);

    const roofStrip = new THREE.Mesh(new THREE.BoxGeometry(bw + 0.02, 0.05, bw + 0.02), winGlowMat);
    roofStrip.position.set(bx, bh - 0.08, bz);
    scene.add(roofStrip);
  });

  // 3. Dynamic Solar & Atmospheric Lighting
  const hemiLight = new THREE.HemisphereLight(0xe0f2fe, 0x0f172a, 0.75);
  scene.add(hemiLight);

  const sunLight = new THREE.DirectionalLight(0xfffbeb, 1.35);
  sunLight.position.set(5, 7, 4);
  sunLight.castShadow = true;
  sunLight.shadow.mapSize.width = 1024;
  sunLight.shadow.mapSize.height = 1024;
  scene.add(sunLight);

  // 4. Clean Energy 3D Mesh Builders
  const deployedUnits = [];
  const turbineRotors = [];
  const solarPanels = [];

  function createWindTurbine(x, z) {
    const grp = new THREE.Group();
    const whiteMat = new THREE.MeshStandardMaterial({ color: "#f8fafc", roughness: 0.3, metalness: 0.25 });
    const hubMat   = new THREE.MeshStandardMaterial({ color: "#10b981", roughness: 0.3, metalness: 0.5 });

    // Tower
    const tower = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.09, 2.1, 16), whiteMat);
    tower.position.y = 1.05;
    tower.castShadow = true;
    grp.add(tower);

    // Nacelle
    const nacelle = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.14, 0.34), whiteMat);
    nacelle.position.set(0, 2.12, 0.04);
    grp.add(nacelle);

    // Rotor Hub & 3 Aerodynamic Blades
    const rotorPivot = new THREE.Group();
    rotorPivot.position.set(0, 2.12, 0.22);

    const nose = new THREE.Mesh(new THREE.SphereGeometry(0.07, 12, 12), hubMat);
    rotorPivot.add(nose);

    for (let i = 0; i < 3; i++) {
      const bladeWrap = new THREE.Group();
      bladeWrap.rotation.z = (i * Math.PI * 2) / 3;
      const blade = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.95, 0.015), whiteMat);
      blade.position.y = 0.48;
      blade.castShadow = true;
      bladeWrap.add(blade);
      rotorPivot.add(bladeWrap);
    }

    grp.add(rotorPivot);
    grp.position.set(x, 0, z);
    grp.userData = { type: "turbine", x, z };
    scene.add(grp);

    deployedUnits.push(grp);
    turbineRotors.push(rotorPivot);
  }

  function createSolarArray(x, z) {
    const grp = new THREE.Group();
    const frameMat = new THREE.MeshStandardMaterial({ color: "#94a3b8", metalness: 0.7, roughness: 0.3 });
    const pvMat    = new THREE.MeshStandardMaterial({ color: "#0284c7", metalness: 0.85, roughness: 0.18 });

    const post = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.05, 0.45, 12), frameMat);
    post.position.y = 0.225;
    grp.add(post);

    const panel = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.04, 0.68), pvMat);
    panel.position.y = 0.48;
    panel.rotation.x = 0.45;
    panel.castShadow = true;
    grp.add(panel);

    grp.position.set(x, 0, z);
    grp.userData = { type: "solar", x, z };
    scene.add(grp);

    deployedUnits.push(grp);
    solarPanels.push(panel);
  }

  function createBatteryBank(x, z) {
    const grp = new THREE.Group();
    const caseMat = new THREE.MeshStandardMaterial({ color: "#1e293b", metalness: 0.5, roughness: 0.4 });
    const ledMat  = new THREE.MeshBasicMaterial({ color: "#10b981" });

    const box = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.55, 0.48), caseMat);
    box.position.y = 0.275;
    box.castShadow = true;
    grp.add(box);

    const bar = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.05, 0.5), ledMat);
    bar.position.y = 0.45;
    grp.add(bar);

    grp.position.set(x, 0, z);
    grp.userData = { type: "battery", x, z };
    scene.add(grp);

    deployedUnits.push(grp);
  }

  // Load Initial Scene
  try {
    const initData = JSON.parse(mount.dataset.initialScene || "[]");
    initData.forEach((u) => {
      if (u.type === "turbine") createWindTurbine(u.x, u.z);
      else if (u.type === "solar") createSolarArray(u.x, u.z);
      else if (u.type === "battery") createBatteryBank(u.x, u.z);
    });
  } catch (e) {}

  // 5. Real-Time Physics Calculation & Sun/Wind Simulation
  const rngWind   = document.getElementById("rngWindSpeed");
  const rngSun    = document.getElementById("rngSunAngle");
  const rngDemand = document.getElementById("rngCityDemand");

  function recalculatePhysics() {
    const windSpeed = parseFloat(rngWind.value || "14.5");
    const sunAngle  = parseInt(rngSun.value || "65", 10);
    const demandMw  = parseFloat(rngDemand.value || "42");

    document.getElementById("lblWindVal").textContent = windSpeed.toFixed(1) + " m/s";
    document.getElementById("lblSunVal").textContent = sunAngle + "°";
    document.getElementById("lblDemandVal").textContent = demandMw.toFixed(1) + " MW";
    document.getElementById("telCityDemand").textContent = demandMw.toFixed(1) + " MW";

    // Update Sun Position & Panel Tilt
    const rad = (sunAngle * Math.PI) / 180;
    sunLight.position.set(Math.cos(rad) * 7, Math.sin(rad) * 8 + 1, 4);
    sunLight.intensity = 0.45 + Math.sin(rad) * 1.15;

    solarPanels.forEach((p) => {
      p.rotation.x = Math.max(0.1, (90 - sunAngle) * 0.012);
    });

    // Count units
    const turbines  = deployedUnits.filter((u) => u.userData.type === "turbine").length;
    const solars    = deployedUnits.filter((u) => u.userData.type === "solar").length;
    const batteries = deployedUnits.filter((u) => u.userData.type === "battery").length;

    // Physics Output Formula
    const windFactor = Math.min(1.4, Math.pow(windSpeed / 14, 2.2));
    const solarFactor = Math.sin(rad);
    const windMw = turbines * 4.5 * windFactor;
    const solarMw = solars * 3.4 * solarFactor;
    const storageBoost = batteries * 1.2;

    const totalGen = windMw + solarMw + storageBoost;
    const netBalance = totalGen - demandMw;
    const co2Tons = Math.round(totalGen * 380);

    document.getElementById("telTotalGen").textContent = totalGen.toFixed(1) + " MW";
    document.getElementById("telCo2Offset").textContent = co2Tons.toLocaleString("en-US") + (isAr ? " طن" : " Tons");
    document.getElementById("telUnitsCount").textContent = deployedUnits.length + (isAr ? " وحدة" : " Units");

    const statusBadge = document.getElementById("gridBalanceStatus");
    if (netBalance >= 0) {
      statusBadge.textContent = (isAr ? "فائض الشبكة: +" : "GRID SURPLUS: +") + netBalance.toFixed(1) + " MW";
      statusBadge.style.color = "#34d399";
    } else {
      statusBadge.textContent = (isAr ? "عجز الشبكة: " : "GRID DEFICIT: ") + netBalance.toFixed(1) + " MW";
      statusBadge.style.color = "#f87171";
    }

    return {
      turbines, solars, batteries, windSpeed, sunAngle, demandMw,
      totalGen: Number(totalGen.toFixed(2)),
      co2Tons
    };
  }

  recalculatePhysics();
  rngWind.addEventListener("input", recalculatePhysics);
  rngSun.addEventListener("input", recalculatePhysics);
  rngDemand.addEventListener("input", recalculatePhysics);

  // Deploy Unit Buttons
  document.querySelectorAll(".deploy-unit-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const uType = btn.dataset.unit;
      const rx = (Math.random() - 0.5) * 5.2;
      const rz = (Math.random() - 0.5) * 3.6 - 0.4;
      if (uType === "turbine") createWindTurbine(rx, rz);
      else if (uType === "solar") createSolarArray(rx, rz);
      else if (uType === "battery") createBatteryBank(rx, rz);
      recalculatePhysics();
      window.showHeliosToast(isAr ? "تمت إضافة الوحدة إلى الشبكة 3D" : "Unit deployed to 3D smart grid");
    });
  });

  document.getElementById("clearLastUnitBtn").addEventListener("click", () => {
    const last = deployedUnits.pop();
    if (!last) return;
    scene.remove(last);
    if (last.userData.type === "turbine") turbineRotors.pop();
    if (last.userData.type === "solar") solarPanels.pop();
    recalculatePhysics();
  });

  document.getElementById("resetSimCamBtn").addEventListener("click", () => {
    camera.position.set(6.2, 4.8, 6.8);
    controls.target.set(0, 0.5, 0);
    controls.update();
  });

  // Save Grid Scenario to MySQL
  document.getElementById("saveScenarioBtn").addEventListener("click", async () => {
    const stats = recalculatePhysics();
    const serialized = deployedUnits.map((u) => ({
      type: u.userData.type,
      x: Number(u.position.x.toFixed(2)),
      z: Number(u.position.z.toFixed(2))
    }));

    const res = await fetch("api/scenarios.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        action: "save",
        city_name: document.getElementById("simCityName").value.trim(),
        wind_turbines: stats.turbines,
        solar_arrays: stats.solars,
        battery_banks: stats.batteries,
        wind_speed_ms: stats.windSpeed,
        sun_elevation_deg: stats.sunAngle,
        city_demand_mw: stats.demandMw,
        generated_mw: stats.totalGen,
        co2_offset_tons: stats.co2Tons,
        scene: serialized
      })
    });
    const data = await res.json();
    if (data.success) {
      window.showHeliosToast(isAr ? "تم حفظ السيناريو (" + data.scenario_code + ")" : "Scenario saved (" + data.scenario_code + ")");
    }
  });

  // Resize
  window.addEventListener("resize", () => {
    const w = mount.clientWidth;
    const h = mount.clientHeight;
    if (w > 0 && h > 0) {
      camera.aspect = w / h;
      camera.updateProjectionMatrix();
      renderer.setSize(w, h);
    }
  });

  // Animation Loop (Rotor RPM scales dynamically with Wind Velocity)
  function animate() {
    requestAnimationFrame(animate);
    const windSpeed = parseFloat(rngWind.value || "14.5");
    const angularVel = windSpeed * 0.0055;
    turbineRotors.forEach((rotor) => {
      rotor.rotation.z -= angularVel;
    });
    controls.update();
    renderer.render(scene, camera);
  }
  animate();
})();
