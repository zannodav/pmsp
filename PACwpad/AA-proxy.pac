//
// Define the network paths (direct, proxy and deny)
//

// Default connection
var direct = "DIRECT";

// Alternate Proxy Server
//var proxymctc = "PROXY 10.95.55.77:3128";//"DIRECT";//"PROXY 192.168.15.170:3128";//10.95.55.99
var proxyaci = "PROXY 10.95.1.139:3128";//10.95.55.65
// Default localhost for denied connections
var deny = "PROXY 127.0.0.1:65535";

//
// Proxy Logic
//

function FindProxyForURL(url, host)
{

// Use Proxy?
//if (dnsDomainIs(host, ".ilportaledellautomobilista.it"))
//   { return proxymctc; }
if (dnsDomainIs(host, ".servizi.aci"))
  { return proxyaci; }
if (dnsDomainIs(host, ".serviziaci.it"))
  { return proxyaci; }
// Default DIRECT 
return direct;

}
