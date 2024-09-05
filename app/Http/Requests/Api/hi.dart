
StoreFile("carteGrise", paperImages[0][0]!, request);
StoreFile("assurance", paperImages[1][0]!, request);
StoreFile("tvm", paperImages[2][0]!, request);
StoreFile("visiteTechnique", paperImages[3][0]!, request);
StoreFile("image", vehicleImage!, request);

"brand" : brandController.text,
"model" : modelController.text,
"immatriculation" : immatriculationController.text,
"color" : colorController.text,
"places" : places.toString(),
"type" : vehicleType,

"tvmYear" : "${tvmExpirationDate[2]}-${tvmExpirationDate[1]}-${tvmExpirationDate[0]}",
"tvmReference" : referenceTVMDateController.text,

"assuranceIssueDate" : "${assuranceIssueDate[2]}-${assuranceIssueDate[1]}-${assuranceIssueDate[0]}",
"assuranceExpirationDate" : "${assuranceExpirationDate[2]}-${assuranceExpirationDate[1]}-${assuranceExpirationDate[0]}",
"assuranceReference" : referenceAssuranceDateController.text,
"assuranceCompany" : assuranceCompanyController.text,

"carteGriseRegisterDate" : "${carteGriseRegisterDate[2]}-${carteGriseRegisterDate[1]}-${carteGriseRegisterDate[0]}",
"carteGriseReference" : referenceCarteGriseDateController.text,

"visiteTechniqueIssueDate" : "${visiteTechniqueIssueDate[2]}-${visiteTechniqueIssueDate[1]}-${visiteTechniqueIssueDate[0]}",
"visiteTechniqueExpirationDate" : "${visiteTechniqueExpirationDate[2]}-${visiteTechniqueExpirationDate[1]}-${visiteTechniqueExpirationDate[0]}",
"visiteTechniqueReference" : referenceVisiteTechniqueDateController.text,
