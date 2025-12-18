let lastData = {}; 

let ctx = document.getElementById("energyChart").getContext("2d");

let chart = new Chart(ctx,{
  type:'line',
  data:{
    labels:[],
    datasets:[
      {label:'Voltage (V)', data:[], borderColor:'#00ffff', tension:0.3},
      {label:'Current (A)', data:[], borderColor:'#ff00ff', tension:0.3},
      {label:'Power (W)', data:[], borderColor:'#00ff00', tension:0.3}
    ]
  },
  options:{
    responsive:true,
    plugins:{
      legend:{labels:{color:'white'}}
    },
    scales:{
      x:{ticks:{color:'white'}},
      y:{ticks:{color:'white'}}
    }
  }
});

function pulse(id,value){
  if(lastData[id] !== value){
    let el = document.getElementById(id);
    el.classList.add("pulse");
    setTimeout(()=>el.classList.remove("pulse"),600);
    lastData[id] = value;
  }
}

function update(){
  fetch("realtime.php")
  .then(r=>r.json())
  .then(d=>{
    let t = new Date().toLocaleTimeString();

    if(chart.data.labels.length > 10){
      chart.data.labels.shift();
      chart.data.datasets.forEach(ds=>ds.data.shift());
    }

    chart.data.labels.push(t);
    chart.data.datasets[0].data.push(d.voltage);
    chart.data.datasets[1].data.push(d.current);
    chart.data.datasets[2].data.push(d.power);

    chart.update();

    document.getElementById("v").innerHTML="⚡ Voltage<br>"+d.voltage+" V";
    document.getElementById("i").innerHTML="🔌 Current<br>"+d.current+" A";
    document.getElementById("p").innerHTML="🔥 Power<br>"+d.power+" W";
    document.getElementById("e").innerHTML="📊 Energy<br>"+d.energy+" Wh";
    document.getElementById("pf").innerHTML="📐 PF<br>"+d.pf;

    // ===== MICRO-ANIMATION (AMAN) =====
    pulse("v", d.voltage);
    pulse("i", d.current);
    pulse("p", d.power);
    pulse("e", d.energy);
    pulse("pf", d.pf);
  });
}

setInterval(update,2000);
