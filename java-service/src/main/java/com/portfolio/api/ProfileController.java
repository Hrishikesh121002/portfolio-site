package com.portfolio.api;
import java.util.Map;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RestController;
/** Small public Java service demonstrating a separately deployable portfolio API. */
@RestController
public class ProfileController {
 @GetMapping("/api/health")
 public Map<String,String> health() { return Map.of("status","ok","service","portfolio-profile-api"); }
 @GetMapping("/api/profile")
 public Map<String,Object> profile() {
  return Map.of("specialty","Full-stack engineering and cloud platforms","focus",new String[]{"Reliable APIs","Accessible product interfaces","Cloud delivery"});
 }
}
