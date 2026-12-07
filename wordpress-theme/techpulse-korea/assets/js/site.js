const officeMapStatus=document.querySelector("#office-map-status");
const prefersReducedMotion=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if(typeof L==="undefined"){
      officeMapStatus.hidden=false;
    }else{
      const officeCoordinates=[38.9303383,-77.2180870];
      const officeMap=L.map("office-map",{scrollWheelZoom:false}).setView(officeCoordinates,15);
      const mapTiles=L.tileLayer("https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}",{
        attribution:'Tiles &copy; <a href="https://www.esri.com/">Esri</a> and its data contributors',
        maxZoom:19
      }).addTo(officeMap);
      mapTiles.on("tileerror",()=>{officeMapStatus.hidden=false});
      L.marker(officeCoordinates).addTo(officeMap).bindPopup("<strong>Realty One Group Capital</strong><br>7925 Jones Branch Dr<br>McLean, VA 22102").openPopup();
    }
    if(!prefersReducedMotion){
      let lastScrollY=window.scrollY;
      let scrollTicking=false;
      const depthTargets=document.querySelectorAll(".lead-copy,.issue-shell,.columns-grid,.latest-grid");
      depthTargets.forEach(el=>el.classList.add("scroll-depth"));

      function updateScrollEffects(){
        const currentScrollY=window.scrollY;
        document.body.classList.toggle("scroll-down",currentScrollY>lastScrollY&&currentScrollY>80);
        document.body.classList.toggle("scroll-up",currentScrollY<lastScrollY);

        depthTargets.forEach(el=>{
          const rect=el.getBoundingClientRect();
          if(rect.bottom<0||rect.top>window.innerHeight)return;
          const progress=(window.innerHeight-rect.top)/(window.innerHeight+rect.height);
          const offset=(progress-.5)*18;
          el.style.transform=`translate3d(0,${offset.toFixed(2)}px,0)`;
        });

        lastScrollY=Math.max(currentScrollY,0);
        scrollTicking=false;
      }

      window.addEventListener("scroll",()=>{
        if(scrollTicking)return;
        scrollTicking=true;
        window.requestAnimationFrame(updateScrollEffects);
      },{passive:true});
      updateScrollEffects();
    }
    const revealSelector=".hero-grid,.heading,.column-card,.side-story,.article,.sidebar-card,.newsletter,.register,.team-card,.info-card,.area-card,.tool-card,.property-type,.service-card,.stat-card";
    const revealObserver=!prefersReducedMotion&&"IntersectionObserver" in window
      ?new IntersectionObserver(entries=>{
        entries.forEach(entry=>{
          if(entry.isIntersecting){
            entry.target.classList.remove("reveal-pending");
            entry.target.classList.add("visible");
            revealObserver.unobserve(entry.target);
          }
        });
      },{threshold:.1,rootMargin:"0px 0px -32px"})
      :null;
    function revealWithin(root=document){
      if(!revealObserver)return;
      const targets=[];
      if(root.matches?.(revealSelector))targets.push(root);
      targets.push(...root.querySelectorAll(revealSelector));
      targets.forEach((el,index)=>{
        if(el.classList.contains("reveal"))return;
        el.classList.add("reveal","reveal-pending");
        el.style.transitionDelay=`${Math.min(index%4,3)*65}ms`;
        revealObserver.observe(el);
      });
    }
    revealWithin();
    function liveCover(n){
      const base=window.dwellWashingtonConfig?.importedMediaBase||"https://assets.agentfire3.com/uploads/sites/2256/";
      let folder="",name="";
      if(n>=90){folder="2025/02";name=`${n}-1-AUTOx380.fit.png`}
      else if(n>=82){folder="2024/07";name=`${n}-1-AUTOx380.fit.png`}
      else if(n>=79){folder="2023/12";name=`${n}-1-AUTOx380.fit.png`}
      else if(n>=77){folder="2023/08";name=`${n}-1-s-AUTOx380.fit.png`}
      else if(n===76){folder="2023/06";name="76-1-AUTOx380.fit.png"}
      else if(n===75){folder="2023/05";name="75-1-AUTOx380.fit.png"}
      else if(n===74){folder="2023/04";name="74-1-AUTOx380.fit.png"}
      else if(n===73){folder="2023/03";name="73-1-1-AUTOx380.fit.png"}
      else if(n===72){folder="2023/02";name="72-1-AUTOx380.fit.png"}
      else if(n===71){folder="2023/01";name="71-1-AUTOx380.fit.png"}
      else if(n===70){folder="2022/12";name="70-1-AUTOx380.fit.png"}
      else if(n===69){folder="2022/11";name="vol69-AUTOx380.fit.png"}
      else if(n===68){folder="2022/11";name="vol68-AUTOx380.fit.png"}
      else if(n===67){folder="2022/10";name="VOL67-AUTOx380.fit.png"}
      else if(n===66){folder="2022/11";name="vol66-AUTOx380.fit.png"}
      else if(n>=63){folder="2022/11";name=`vol${n}-AUTOx380.fit.png`}
      else if(n===62){folder="2022/11";name="62-1-AUTOx380.fit.png"}
      else if(n>=54){folder="2022/11";name=`vol${n}-AUTOx380.fit.png`}
      else if(n===53){folder="2022/11";name="vol53-AUTOx380.fit.png"}
      else if(n===52){folder="2022/11";name="vol52-AUTOx380.fit.png"}
      else if(n===51){folder="2022/11";name="vol51-AUTOx380.fit.png"}
      else if(n>=47){folder="2022/02";name=`${51-n}-AUTOx380.fit.jpg`}
      else if(n>=40){folder="2022/11";name=`vol${n}-AUTOx380.fit.png`}
      else if(n>=31){folder="2022/11";name=`vol${n}-AUTOx380.fit.png`}
      else if(n>=21){
        if(n===21){folder="2022/10";name="vol21-AUTOx380.fit.png"}
        else{
          folder="2022/11";
          name=n===25?"vol25-2-AUTOx380.fit.png":`vol${n}-AUTOx380.fit.png`;
        }
      }
      else if(n>=12){
        folder="2022/10";
        const special={20:"vol20",19:"vol19",18:"vol18",17:"vol17",16:"vol16",15:"vol15-1",14:"vol14",13:"vol13",12:"vol12-1"};
        name=`${special[n]}-AUTOx380.fit.png`;
      }
      else if(n===11){folder="2022/10";name="vol11-AUTOx380.fit.png"}
      else if(n===10){folder="2022/10";name="Vol10-AUTOx380.fit.png"}
      else if(n===9){folder="2022/10";name="vol9-AUTOx380.fit.png"}
      else if(n===8){folder="2022/10";name="vol8-AUTOx380.fit.png"}
      else if(n===7){folder="2022/10";name="vol7-AUTOx380.fit.png"}
      else if(n===6){folder="2022/10";name="vol6-AUTOx380.fit.png"}
      else if(n>=2){folder="2022/10";name=n===5?"vol5-AUTOx380.fit.png":n===4?"vol4-AUTOx380.fit.png":n===3?"vol3-AUTOx380.fit.png":n===2?"Vol2-AUTOx380.fit.png":"vol1-AUTOx380.fit.png"}
      else{folder="2022/10";name="vol1-AUTOx380.fit.png"}
      return base+folder+"/"+name;
    }
    function liveIssueUrl(n){
      if(n===96)return "https://issuu.com/myhomeproject/docs/vol_96_";
      if(n===95)return "https://issuu.com/myhomeproject/docs/vol_95_";
      if(n===73)return "https://issuu.com/myhomeproject/docs/73_f7d6dc803c8c20";
      if(n===55)return "https://issuu.com/myhomeproject/docs/20220115";
      if(n===54)return "https://issuu.com/myhomeproject/docs/20220101";
      if(n===53)return "https://issuu.com/myhomeproject/docs/20211215";
      if(n===51)return "https://issuu.com/myhomeproject/docs/20211115";
      if(n===50)return "https://issuu.com/myhomeproject/docs/20211101";
      if(n===48)return "https://issuu.com/myhomeproject/docs/20211001";
      if(n===47)return "https://issuu.com/myhomeproject/docs/20210915";
      if(n===46)return "https://issuu.com/myhomeproject/docs/20210901";
      if(n===42)return "https://issuu.com/myhomeproject/docs/20210628";
      if(n===41)return "https://issuu.com/myhomeproject/docs/20210614";
      if(n===39)return "https://issuu.com/myhomeproject/docs/39_pdf";
      if(n>=89)return `https://issuu.com/myhomeproject/docs/${n}${n<=89?"?fr=xKAE9_zU1NQ":""}`;
      if(n>=82)return `https://issuu.com/myhomeproject/docs/${n}?fr=xKAE9_zU1NQ`;
      if(n>=79)return `https://issuu.com/myhomeproject/docs/${n}?fr=xKAE9_zU1NQ`;
      if(n>=76)return `https://issuu.com/myhomeproject/docs/${n}?fr=xKAE9_zU1NQ`;
      return `https://issuu.com/myhomeproject/docs/${n}`;
    }
    const issues=Array.from({length:96},(_,i)=>{
      const n=96-i;
      const monthNames=["2025年2月","2025年1月","2024年12月","2024年11月","2024年10月","2024年9月","2024年8月","2024年7月"];
      const archiveDates={82:"2023年12月",81:"2023年11月",80:"2023年10月",79:"2023年9月"};
      const date=n>=89?monthNames[96-n]:archiveDates[n]||"数字期刊存档";
      return {vol:`VOL.${n}`,date,title:`华府安家数字期刊`,kicker:"房市 · 社区 · 置业",url:liveIssueUrl(n),location:"Washington D.C. · Virginia · Maryland"};
    });
    const coverImages=issues.map((item,index)=>liveCover(96-index));
    const articles=[
      {cat:"购房",title:"How Trees Can Affect A Property",desc:"Benefits, risks, and costs buyers often miss.",url:"https://techpulsekorea.com/how-trees-can-affect-a-property-the-benefits-risks-and-costs-buyers-often-miss/"},
      {cat:"购房",title:"Should You Make A Backup Offer?",desc:"How backup offers actually work.",url:"https://techpulsekorea.com/should-you-make-a-backup-offer-on-a-house-how-backup-offers-actually-work/"},
      {cat:"社区",title:"Buying A Home With A Shared Driveway",desc:"Know the ownership, use, and maintenance issues.",url:"https://techpulsekorea.com/buying-a-home-with-a-shared-driveway-what-to-know-before-you-commit/"},
      {cat:"购房",title:"Buying A Home With A Retaining Wall",desc:"Warning signs and questions to ask.",url:"https://techpulsekorea.com/buying-a-home-with-a-retaining-wall-warning-signs-and-questions-to-ask/"},
      {cat:"市场",title:"What Is A Rent-Back Agreement?",desc:"How sellers can stay after closing.",url:"https://techpulsekorea.com/what-is-a-rent-back-agreement-how-sellers-can-stay-in-their-home-after-closing/"},
      {cat:"市场",title:"Property Tax Reassessment",desc:"Why your tax bill could change after buying.",url:"https://techpulsekorea.com/property-tax-reassessment-after-buying-a-home-why-your-tax-bill-could-change/"},
      {cat:"购房",title:"Buying A Home With A Private Well",desc:"Water testing, maintenance, and questions to ask.",url:"https://techpulsekorea.com/buying-a-home-with-a-private-well-water-testing-maintenance-and-questions-to-ask/"},
      {cat:"购房",title:"What Stays With The House When You Move?",desc:"Fixtures, appliances, and personal property explained.",url:"https://techpulsekorea.com/what-stays-with-the-house-when-you-move-fixtures-appliances-and-personal-property-explained/"},
      {cat:"社区",title:"Buying A Home With A Septic System",desc:"What to check first before making an offer.",url:"https://techpulsekorea.com/buying-a-home-with-a-septic-system-what-you-should-check-first/"},
      {cat:"市场",title:"Estimate A Home’s Utility Costs",desc:"How to estimate utilities before you buy.",url:"https://techpulsekorea.com/how-to-estimate-a-homes-utility-costs-before-you-buy/"},
      {cat:"购房",title:"Unpermitted Renovations",desc:"What home buyers need to know before an offer.",url:"https://techpulsekorea.com/unpermitted-renovations-what-home-buyers-need-to-know-before-making-an-offer/"},
      {cat:"购房",title:"What Is A Sewer Scope Inspection?",desc:"Is a sewer scope inspection worth getting?",url:"https://techpulsekorea.com/what-is-a-sewer-scope-inspection-and-is-it-worth-getting-one/"}
    ];
    let page=0,auto=!prefersReducedMotion,issueTransition=false,pausedByInteraction=false;
    let timer=null,touchStartX=0;
    const issuesNode=document.querySelector("#issues");
    const progressBar=document.querySelector("#issue-progress-bar");
    function renderIssues(){
      issuesNode.innerHTML=Array.from({length:5},(_,i)=>{
        const n=(page+i)%issues.length,item=issues[n];
        return `<article class="issue" aria-label="${item.vol}《${item.title}》"><a href="#reader" data-reader="${n}" aria-label="预览${item.vol}《${item.title}》">        <div class="cover"><img src="${coverImages[n]}" alt="${item.vol}期刊封面" loading="lazy"></div><h3 class="issue-title">${item.vol} · 내집장만</h3><div class="issue-date">${item.date}</div><span class="issue-link">Issuu에서 읽기 ↗</span></a></article>`;
      }).join("");
      const dotWindowStart=Math.floor(page/12)*12;
      const dotWindow=Array.from({length:Math.min(12,issues.length-dotWindowStart)},(_,i)=>dotWindowStart+i);
      document.querySelector("#dots").innerHTML=dotWindow.map(i=>`<button class="${i===page?"on":""}" data-page="${i}" aria-label="显示${issues[i].vol}" aria-pressed="${i===page}"></button>`).join("");
      document.querySelector("#issue-live").textContent=`第 ${page+1} 期，共 ${issues.length} 期：${issues[page].title}`;
    }
    function resetProgress(){
      progressBar.classList.remove("running");
      void progressBar.offsetWidth;
      if(auto&&!pausedByInteraction&&!document.hidden)progressBar.classList.add("running");
    }
    function startAutoplay(){
      if(timer)clearInterval(timer);
      timer=setInterval(()=>{
        if(auto&&!pausedByInteraction&&!document.hidden)move(1);
      },5200);
      resetProgress();
    }
    function move(step,targetIndex=null){
      if(issueTransition)return;
      issueTransition=true;
      const direction=targetIndex===null?(step>0?"next":"prev"):(targetIndex>page?"next":"prev");
      issuesNode.classList.add(`is-moving-${direction}`);
      window.setTimeout(()=>{
        issuesNode.classList.remove(`is-moving-${direction}`);
        page=targetIndex===null?(page+step+issues.length)%issues.length:targetIndex;
        renderIssues();
        void issuesNode.offsetWidth;
        issuesNode.classList.add(`is-entering-${direction}`);
        window.setTimeout(()=>{
          issuesNode.classList.remove(`is-entering-${direction}`);
          issueTransition=false;
        },prefersReducedMotion?0:650);
      },prefersReducedMotion?0:240);
      resetProgress();
    }
    renderIssues();
    startAutoplay();
    document.querySelector("#next").onclick=()=>move(1);
    document.querySelector("#prev").onclick=()=>move(-1);
    document.querySelector("#dots").onclick=e=>{
      const b=e.target.closest("[data-page]");
      if(!b)return;
      const target=Number(b.dataset.page);
      if(target!==page)move(0,target);
    };
    const autoplay=document.querySelector("#autoplay");
    autoplay.setAttribute("aria-pressed",String(auto));
    autoplay.textContent=auto?"Ⅱ 暂停":"▶ 播放";
    autoplay.onclick=()=>{
      auto=!auto;
      autoplay.setAttribute("aria-pressed",String(auto));
      autoplay.textContent=auto?"Ⅱ 暂停":"▶ 播放";
      resetProgress();
    };
    const issueShell=document.querySelector(".issue-shell");
    issueShell.addEventListener("keydown",e=>{
      if(e.key==="ArrowRight"){e.preventDefault();move(1)}
      if(e.key==="ArrowLeft"){e.preventDefault();move(-1)}
      if(e.key===" "){e.preventDefault();autoplay.click()}
    });
    issuesNode.addEventListener("mouseenter",()=>{pausedByInteraction=true;resetProgress()});
    issuesNode.addEventListener("mouseleave",()=>{pausedByInteraction=false;resetProgress();startAutoplay()});
    issuesNode.addEventListener("touchstart",e=>{touchStartX=e.changedTouches[0].clientX},{passive:true});
    issuesNode.addEventListener("touchend",e=>{
      const distance=e.changedTouches[0].clientX-touchStartX;
      if(Math.abs(distance)>45)move(distance<0?1:-1);
    },{passive:true});
    const reader=document.querySelector("#reader");
    let readerTrigger=null,readerIndex=0;
    function closeReader(){reader.classList.remove("open");document.body.style.overflow="";if(readerTrigger)readerTrigger.focus()}
    function openReader(n,trigger){
      readerIndex=(n+issues.length)%issues.length;
      const item=issues[readerIndex];
      readerTrigger=trigger||readerTrigger;
      document.querySelector("#reader-title").textContent=`华府安家 ${item.vol}`;
      document.querySelector("#reader-heading").textContent=item.title;
      document.querySelector("#reader-image").src=coverImages[readerIndex];
      document.querySelector("#reader-image").alt=`${item.title}期刊封面`;
      document.querySelector("#reader-location").innerHTML=`<strong>覆盖区域：</strong>${item.location}`;
      document.querySelector("#reader-full").href=item.url;
      reader.classList.add("open");
      document.body.style.overflow="hidden";
      document.querySelector(".reader-close").focus();
    }
    issuesNode.onclick=e=>{const a=e.target.closest("[data-reader]");if(a){e.preventDefault();openReader(Number(a.dataset.reader),a)}};
    document.querySelector(".reader-close").onclick=closeReader;
    document.querySelector("#reader-prev").onclick=()=>openReader(readerIndex-1);
    document.querySelector("#reader-next").onclick=()=>openReader(readerIndex+1);
    reader.onclick=e=>{if(e.target===reader)closeReader()};
    document.addEventListener("keydown",e=>{
      if(!reader.classList.contains("open"))return;
      if(e.key==="Escape")closeReader();
      if(e.key==="ArrowLeft")openReader(readerIndex-1);
      if(e.key==="ArrowRight")openReader(readerIndex+1);
    });
    function renderArticles(filter="全部"){
      const list=filter==="全部"?articles:articles.filter(a=>a.cat===filter);
      document.querySelector("#articles").innerHTML=list.map(a=>{
        const slug=decodeURIComponent(new URL(a.url).pathname.split("/").filter(Boolean).pop()||"news");
        return `<article class="article"><a href="${window.location.origin}/?site_page=${encodeURIComponent(slug)}"><span class="tag">${a.cat}</span><h3>${a.title}</h3><p>${a.desc}</p><div class="meta">TechPulse Korea · Read article preview</div></a></article>`;
      }).join("");
      revealWithin(document.querySelector("#articles"));
    }
    renderArticles();
    document.querySelector(".filters").onclick=e=>{const b=e.target.closest("[data-filter]");if(!b)return;document.querySelectorAll(".filter").forEach(x=>{x.classList.remove("active");x.setAttribute("aria-pressed","false")});b.classList.add("active");b.setAttribute("aria-pressed","true");renderArticles(b.dataset.filter)};
    document.querySelector("#newsletter").onsubmit=e=>{
      e.preventDefault();
      const input=document.querySelector("#newsletter-email");
      const status=document.querySelector("#newsletter-status");
      if(!input.checkValidity()){status.textContent="请输入有效的电子邮箱地址。";input.focus();return}
      e.currentTarget.reset();
      status.textContent="感谢关注！这是演示预览，邮件订阅服务尚未启用。";
    };
    document.querySelector("#company-registration").onsubmit=e=>{
      e.preventDefault();
      const form=e.currentTarget;
      const status=document.querySelector("#registration-status");
      if(!form.checkValidity()){status.textContent="请填写姓名和有效的电子邮箱地址。";form.reportValidity();return}
      status.textContent="注册资料已在演示界面中填写完成。正式上线后需连接表单与邮件系统。";
      form.reset();
    };
    document.querySelector("#paper-subscription").onsubmit=e=>{
      e.preventDefault();
      const form=e.currentTarget;
      const status=document.querySelector("#subscription-status");
      if(!form.checkValidity()){status.textContent="请填写姓名和有效的电子邮箱地址。";form.reportValidity();return}
      status.textContent="订阅登记已在演示界面中填写完成。正式上线后需连接表单与邮件系统。";
      form.reset();
    };
