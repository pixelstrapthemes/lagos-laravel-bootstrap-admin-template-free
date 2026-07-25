(function () {

    var options = {
        series: [{
          name: 'Revenue',
          data: [92, 64, 43, 80, 58, 92, 46, 76, 80]
        }, {
          name: 'Revenue',
          data: [20, 48, 69, 32, 54, 20, 66, 36, 32],
        },
      ],
      chart: {
        type: 'bar',
        offsetY: 30,
        toolbar: {
          show: false
        },
        height: 100,
        stacked: true,
      },
       states: {          
        hover: {
          filter: {
            type: 'darken',
            value: 1,
          }
        }           
      },
      plotOptions: {
        bar: {
          horizontal: false,
          s̶t̶a̶r̶t̶i̶n̶g̶S̶h̶a̶p̶e̶: 'flat',
          e̶n̶d̶i̶n̶g̶S̶h̶a̶p̶e̶: 'flat',
          borderRadius: 3,
          columnWidth: '55%',
        }
      },  
      dataLabels: {
        enabled: false
      },
      grid: {
        yaxis: {
          lines: {
              show: false
          }
        },
      },
      xaxis: {
        labels: {
          show: false,
        },
        axisBorder: {
          show: false,
        },
        axisTicks: {
          show: false,
        },
      },
      yaxis: {
        show: false,
        dataLabels: {
          enabled: true
        },
      },
      fill: {
        opacity: 1,
        colors: [LagosAdminConfig.primary, '#dedffc']
      },
      legend: {
        show: false
      },
      tooltip: {
        custom: function ({ series, seriesIndex, dataPointIndex,}) {
          return '<div class="apex-tooltip p-2">' + '<span>' + '<span class="bg-primary">' + '</span>' + 'Revenue' + '<h3>' + '$'+ series[seriesIndex][dataPointIndex] + '<h3/>'  + '</span>' + '</div>';
        },
      },
      responsive: [
        {
          breakpoint: 768,
          options:{
            chart:{
              offsetY: 45,
            }
          }
        },
    ],
    };
    var chart = new ApexCharts(document.querySelector("#earning-chart"), options);
    chart.render();

    var options = {
        series: [{
          name: "Sales",
          data: [15, 25, 20, 35, 16, 18 , 10 , 22 , 18 , 25 , 17],
      }],
        chart: {
        type: 'area',
        height: 120,
        offsetY: 50,
        zoom: {
          enabled: false
        },
        toolbar: {
          show: false,
        }, 
        dropShadow: {
          enabled: true,
          top: 5,
          left: 0,
          bottom: 3,
          blur: 2,
          color: LagosAdminConfig.secondary,
          opacity: 0.2,
        },
      },
      colors: [LagosAdminConfig.secondary],
      fill: {
        type: "gradient",
        gradient: {
          shadeIntensity: 1,
          opacityFrom: 0.6,
          opacityTo: 0.2,
          stops: [0, 100, 100]
        }
      },
      dataLabels: {
        enabled: false
      },
      grid: {
        show: false,
      },
        xaxis: {
          labels: {
            show: false,
          },
          axisBorder: {
            show: false,
          },
          axisTicks: {
            show: false,
          },
        },
        yaxis: {
          show: false,
        },
        stroke: {
          curve: 'smooth',
          width: 2,
        },
        tooltip: {
            custom: function ({ series, seriesIndex, dataPointIndex,}) {
              return '<div class="apex-tooltip p-2">' + '<span>' + '<span class="bg-primary">' + '</span>' + 'Sales' + '<h3>' + '$'+ series[seriesIndex][dataPointIndex] + '<h3/>'  + '</span>' + '</div>';
            },
          },
      };
      var chart = new ApexCharts(document.querySelector("#sales-chart"), options);
      chart.render();

      var options = {
        series: [{
          name: "Desktops",
          data: [10, 35, 15, 78, 40, 60, 12, 60],
      }],
        chart: {
        type: 'area',
        height: 120,
        offsetY: 50,
        zoom: {
          enabled: false
        },
        toolbar: {
          show: false,
        }, 
        dropShadow: {
          enabled: true,
          top: 5,
          left: 0,
          bottom: 3,
          blur: 2,
          color: '#1669A3',
          opacity: 0.2,
        },
      },
      colors: ['#1669A3'],
      fill: {
        type: "gradient",
        gradient: {
          shadeIntensity: 1,
          opacityFrom: 0.6,
          opacityTo: 0.2,
          stops: [0, 100, 100]
        }
      },
      dataLabels: {
        enabled: false
      },
      grid: {
        show: false,
      },
        xaxis: {
          labels: {
            show: false,
          },
          axisBorder: {
            show: false,
          },
          axisTicks: {
            show: false,
          },
        },
        yaxis: {
          show: false,
        },
        stroke: {
          curve: 'straight',
          width: 2,
        },
        tooltip: {
            custom: function ({ series, seriesIndex, dataPointIndex,}) {
              return '<div class="apex-tooltip p-2">' + '<span>' + '<span class="bg-primary">' + '</span>' + 'customer' + '<h3>' + '$'+ series[seriesIndex][dataPointIndex] + '<h3/>'  + '</span>' + '</div>';
            },
          },
      };
      var chart = new ApexCharts(document.querySelector("#total-customer-chart"), options);
      chart.render();

      var income = {
        series: [80],
        chart: {
          type: 'radialBar',
          offsetY: 50,
          height: 180, 
          sparkline: {
            enabled: false,
          },
        },
        plotOptions: {
          radialBar: {
            startAngle: -90,
            endAngle: 90,
            hollow: {
              size: '55%',
            },
            track: {
              background: "#ffebe1",
              strokeWidth: '120%',
            },
            dataLabels: {
              name: {
                show: false,
                color: 'var(--title)',
                fontSize: '17px',
              },
              value: {
                offsetY: -2,
                fontSize: '22px',
              }
            }
          }
        },
        xaxis: {
        },
        stroke: {
          lineCap: 'round'
        },
        colors: ['#D77748'],
        responsive: [
          {
            breakpoint: 1800,
            options:{
              chart:{
                height: 160,
                offsetY: 60,
              }
            }
          },
          {
            breakpoint: 768,
            options:{
              chart:{
                offsetY: 30,
              }
            }
          },
      ],
      };
      var IncomechrtchartEl = new ApexCharts(document.querySelector("#total-product-chart"), income);
      IncomechrtchartEl.render();

//Recent Chart
var options = {
  series: [
    {
      type: "line",
      data: [150, 470, 250, 380, 100, 480, 420],
    },
    {
      type: "area",
      data: [300, 180, 420, 250, 320, 180, 400],
    },
  ],
  chart: {
    height: 340,
    type: "area",
    toolbar: {
      show: false,
    },
    dropShadow: {
      enabled: true,
      left: 8,
      blur: 0,
      color: LagosAdminConfig.primary,
      opacity: 0.1,
    },
  },
  dataLabels: {
    enabled: false,
  },
  stroke: {
    curve: "smooth",
    width: [5, 0],
    colors: [LagosAdminConfig.primary, LagosAdminConfig.primary],
  },

  grid: {
    borderColor: "#3f3a591a",
  },

  fill: {
    type: "solid",
    opacity: [1, 0.2],
  },
  tooltip: {
    marker: {
      show: false,
    },
    fixed: {
      enabled: false,
      position: "bottomRight",
      offsetX: 0,
      offsetY: 0,
    },
    shared: true,
    intersect: false,
    y: {
      formatter: function (y) {
        if (typeof y !== "undefined") {
          return y.toFixed(0) + " k";
        }
        return y;
      },
    },
  },
  xaxis: {
    type: "month",
    categories: ["Jan", "Feb", "Mar", "April", "May", "June", "July"],
    axisBorder: {
      show: false,
    },
    axisTicks: {
      show: false,
    },
    crosshairs: {
      show: true,
      width: 50,
      position: "back",
      opacity: 0.2,
      stroke: {
        color: LagosAdminConfig.primary,
        width: 0,
        dashArray: 0,
      },

      fill: {
        type: "solid",
        color: LagosAdminConfig.primary,
      },
    },
    tooltip: {
      marker: {
        show: false,
      },
      show: false,
      enabled: false,
    },
  },
  legend: {
    show: false,
  },
  responsive: [
    {
      breakpoint: 575,
      options: {
        chart: {
          height: 280,
        },
      },
    },

    {
      breakpoint: 400,
      options: {
        chart: {
          height: 230,
        },
      },
    },
  ],
  colors: [LagosAdminConfig.primary, "#99cef1"],
};
var chart = new ApexCharts(document.querySelector("#recent-chart"), options);
chart.render();

var options = {
  series: [50, 30 , 20],
  chart: {
  type: 'donut',
  height: 410,
},
plotOptions: {
  pie: {
    expandOnClick: false,
    startAngle: -90,
    endAngle: 90,
    offsetY: 10,
    donut: {
      size: "75%",
      labels: {
        show: true,
        name: {
          offsetY: -10,
        },
        value: {
          offsetY: -50,
        },
        total: {
          show: true,
          fontSize: "18px",
          fontFamily: "'Jost', sans-serif",
          fontWeight: 500,
          label: "Product Sales",
          color: "#959595",
          formatter: (w) => "14,937",
        },
      },
    },
    customScale: 1,
    offsetX: 0,
    offsetY: 0,
  },
},
grid: {
  padding: {
    bottom: -120
  }
},
colors: [ LagosAdminConfig.primary , LagosAdminConfig.secondary , "#D77748"],
responsive: [
  {
    breakpoint: 1601,
    options: {
      chart: {
        height: 340,
      },
    },
  },
  {
    breakpoint: 420,
    options: {
      chart: {
        height: 280,
      },
    },
  },
],
legend: {
  show: false,
},
dataLabels: {
  enabled: false,
},
};
var chart = new ApexCharts(document.querySelector("#categories"), options);
chart.render();

  // total profit start//
  var options55 = {
    series:[{
          name:'Total Profit',
          type:'column',              
          data:[20,20,40,30,60,50,35,25,50,45,55,60,20,45,20,20]
        },
        {
          name:'Total Profit',
          type:'area',              
          data: [50,50,45,55,50,60,56,58,50,65,60,50,60,52,55,55]
        }   
      ],   
      chart: {
        height: 280,
        type: "bar",
        offsetY: 15,
        toolbar: {
          show:false,
        },
      },   
      plotOptions:{
        bar:{         
          horizontal: false,
          columnWidth: "20px",
          startingShape: "rounded",
          endingShape: "rounded",         
        },
      },
      fill:{        
        opacity:[1, 0.05],     
        gradient:{
          type:"vertical",       
          opacityFrom:0.5,
          opacityTo:0.1,
          stops: [100, 100, 100]       
        }
      },  
      stroke: {
        show:false,
      },
      legend:{
        show:false,
      },
      grid: {
        show: false,
        padding: {
          top: -35,
          right: -45,
          bottom: -20,
          left: -35
        },
      },
      dataLabels: {
        enabled:false
      },   
      xaxis: {     
        axisBorder: {
          show: false
        },
        labels:{
          show:false,
        },
        axisTicks:{
          show:false,
         },
      },
       yaxis: {
        labels: {
          show:false,
        }
      },
    colors:[LagosAdminConfig.primary],
    responsive: [
      {
        breakpoint: 1200,
        options: {
          chart: {
            height: 260,
          },
        },
      },
    ],
  };
  
  var chart55 = new ApexCharts(document.querySelector("#total-profit"),
   options55
   );
  chart55.render();
  //total profit end//
   
})();
